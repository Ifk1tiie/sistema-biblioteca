<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountActivationController extends Controller
{
    // Muestra la vista del formulario de registro.
    public function show()
    {
        return view('auth.register');
    }

    // Recibe los datos del usuario y envía el código de activación al correo institucional.
    public function sendCode(Request $request)
    {
        $personType = $request->input('person_type');
        $documentType = $request->input('document_type');

        // Normaliza el número de documento cuando se trata de un estudiante.
        if ($personType === 'student') {
            $request->merge([
                'identifier' => Student::normalizeDocumentNumber((string) $request->input('identifier', '')),
            ]);
        }

        // Define las reglas de validación según el tipo de persona.
        $identifierRules = ['required', 'string', 'max:40'];

        if ($personType === 'student') {
            $identifierRules[] = Student::documentNumberFormatRule(
                is_string($documentType) ? $documentType : null
            );
        } else {
            $identifierRules[] = 'regex:/^[A-Za-z0-9-]{3,30}$/';
        }

        // Valida los datos recibidos del formulario.
        $data = $request->validate([
            'person_type' => ['required', 'in:student,teacher'],
            'document_type' => [
                'required_if:person_type,student',
                'nullable',
                Rule::in(array_keys(Student::documentTypes())),
            ],
            'identifier' => $identifierRules,
        ], [
            'document_type.required_if' => 'Selecciona el tipo de documento.',
            'document_type.in' => 'El tipo de documento seleccionado no es válido.',
            'identifier.regex' => 'El formato del documento o código de empleado no es válido.',
        ]);

        // Busca el registro correspondiente en la base de datos.
        if ($data['person_type'] === 'student') {
            $identifier = Student::normalizeDocumentNumber($data['identifier']);

            $person = Student::where('document_type', $data['document_type'])
                ->where(function ($query) use ($identifier) {
                    $query->where('document_number', $identifier)
                        ->orWhere('cip', $identifier);
                })
                ->first();
        } else {
            $identifier = strtoupper(trim($data['identifier']));
            $person = Teacher::whereRaw('UPPER(employee_code) = ?', [$identifier])->first();
        }

        // La respuesta es siempre igual para no revelar si el registro existe.
        if (!$person || $person->user_id || blank($person->email) ||
            ($data['person_type'] === 'student' && !$person->document_verified_at)) {
            return back()->with('status', 'Si los datos corresponden a un registro habilitado, enviaremos un código al correo institucional registrado.');
        }

        // Genera un código aleatorio de seis dígitos para verificar la identidad.
        $code = (string) random_int(100000, 999999);

        // Invalida los códigos anteriores que todavía no han sido utilizados.
        DB::table('account_activation_codes')
            ->where('person_type', $data['person_type'])
            ->where('person_id', $person->id)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        // Guarda el código cifrado en la base de datos con una vigencia de 10 minutos.
        $challengeId = DB::table('account_activation_codes')->insertGetId([
            'person_type' => $data['person_type'],
            'person_id' => $person->id,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
            'used_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        try {
            // Envía el código de activación al correo institucional registrado.
            Mail::raw(
                "Tu código para activar la cuenta de Biblioteca Digital es: {$code}\n\nVence en 10 minutos. Si no solicitaste este código, ignora este mensaje.",
                function ($message) use ($person) {
                    $message->to($person->email)->subject('Código de activación - Biblioteca Digital');
                }
            );
        } catch (\Throwable $exception) {
            // Invalida el código si ocurre un error durante el envío del correo.
            DB::table('account_activation_codes')->where('id', $challengeId)->update(['used_at' => now()]);
            report($exception);

            return back()->withErrors(['identifier' => 'No se pudo enviar el correo. Contacta al administrador.']);
        }

        // Guarda el identificador del proceso de activación en la sesión.
        $request->session()->put('activation_challenge_id', $challengeId);
        $request->session()->forget(['verified_activation', 'verified_activation_at']);

        // Redirige al usuario a la pantalla donde debe ingresar el código recibido.
        return redirect()->route('register.verify')->with('status', 'Si los datos corresponden a un registro habilitado, enviaremos un código al correo institucional registrado.');
    }

    // Muestra la pantalla para ingresar el código de verificación.
    public function showVerify(Request $request)
    {
        // Comprueba que exista un proceso de activación iniciado.
        abort_unless($request->session()->has('activation_challenge_id'), 403);

        return view('auth.verify');
    }

    // Comprueba que el código ingresado sea correcto y esté vigente.
    public function verify(Request $request)
    {
        // Valida que el código tenga exactamente seis dígitos.
        $request->validate(['code' => ['required', 'digits:6']]);

        // Recupera el código de activación asociado a la sesión actual.
        $challenge = DB::table('account_activation_codes')
            ->where('id', $request->session()->get('activation_challenge_id'))
            ->first();

        // Comprueba que el código exista, no haya sido utilizado, no esté vencido y no supere los intentos permitidos.
        if (!$challenge || $challenge->used_at || now()->greaterThan($challenge->expires_at) || $challenge->attempts >= 5) {
            $request->session()->forget('activation_challenge_id');

            return redirect()->route('register')->withErrors(['identifier' => 'El código venció o ya no es válido. Solicita uno nuevo.']);
        }

        // Compara el código ingresado con el código cifrado almacenado.
        if (!Hash::check($request->code, $challenge->code_hash)) {
            // Aumenta el contador de intentos fallidos.
            DB::table('account_activation_codes')->where('id', $challenge->id)->increment('attempts');

            return back()->withErrors(['code' => 'El código ingresado no es correcto.']);
        }

        // Marca el código como utilizado para impedir que vuelva a emplearse.
        DB::table('account_activation_codes')->where('id', $challenge->id)->update(['used_at' => now()]);

        // Guarda los datos de la persona cuya identidad fue verificada.
        $request->session()->put('verified_activation', [
            'person_type' => $challenge->person_type,
            'person_id' => $challenge->person_id,
        ]);

        // Registra el momento en que se completó la verificación.
        $request->session()->put('verified_activation_at', now()->timestamp);

        // Elimina el identificador del código de activación de la sesión.
        $request->session()->forget('activation_challenge_id');

        // Redirige al usuario para que establezca su contraseña.
        return redirect()->route('register.password');
    }

    // Muestra el formulario para establecer una nueva contraseña.
    public function showPassword(Request $request)
    {
        // Comprueba que el usuario haya verificado previamente su identidad.
        $this->ensureVerified($request);

        return view('auth.set-password');
    }

    // Completa la activación y crea la cuenta del usuario.
    public function complete(Request $request)
    {
        // Verifica que el proceso de activación siga siendo válido.
        $activation = $this->ensureVerified($request);

        // Valida que la contraseña cumpla con los requisitos de seguridad.
        $data = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        // Ejecuta la creación de la cuenta dentro de una transacción para mantener la integridad de los datos.
        $user = DB::transaction(function () use ($activation, $data) {
            // Identifica si la cuenta pertenece a un estudiante o a un docente.
            if ($activation['person_type'] === 'student') {
                $person = Student::whereKey($activation['person_id'])->lockForUpdate()->firstOrFail();
                $roleName = 'Estudiante';
            } else {
                $person = Teacher::whereKey($activation['person_id'])->lockForUpdate()->firstOrFail();
                $roleName = 'Docente';
            }

            // Comprueba que el registro todavía no tenga una cuenta asociada y tenga un correo registrado.
            if ($person->user_id || blank($person->email)) {
                abort(403, 'Este registro ya tiene una cuenta o no está habilitado.');
            }

            // Evita que un correo institucional esté asociado a más de una cuenta.
            if (User::where('email', $person->email)->exists()) {
                abort(422, 'El correo institucional ya está asociado a otra cuenta. Contacta al administrador.');
            }

            // Crea el usuario con sus datos personales y la contraseña establecida.
            $user = User::create([
                'name' => trim($person->first_name.' '.$person->last_name),
                'email' => $person->email,
                'email_verified_at' => now(),
                'password' => $data['password'],
            ]);

            // Busca o crea el rol correspondiente al tipo de usuario.
            $role = Role::firstOrCreate(
                ['name' => $roleName],
                ['description' => $roleName === 'Estudiante' ? 'Cuenta personal de estudiante' : 'Cuenta personal de docente']
            );

            // Busca o crea el permiso para consultar el catálogo de libros.
            $permission = Permission::firstOrCreate(
                ['name' => 'ver_libros'],
                ['description' => 'Consultar y buscar libros del catálogo']
            );

            // Asocia el permiso al rol y asigna el rol al nuevo usuario.
            $role->permissions()->syncWithoutDetaching([$permission->id]);
            $user->roles()->sync([$role->id]);

            // Vincula la cuenta creada con el registro del estudiante o docente.
            $person->user_id = $user->id;
            $person->save();

            return $user;
        });

        // Limpia los datos de verificación almacenados en la sesión.
        $request->session()->forget(['verified_activation', 'verified_activation_at']);

        // Inicia sesión automáticamente con la cuenta recién creada.
        Auth::login($user);

        // Regenera la sesión para mejorar la seguridad después del inicio de sesión.
        $request->session()->regenerate();

        // Redirige al usuario al panel principal con un mensaje de confirmación.
        return redirect()->route('dashboard')->with('success', 'Tu cuenta fue activada correctamente.');
    }

    // Comprueba que la identidad haya sido verificada y que la verificación no haya vencido.
    private function ensureVerified(Request $request): array
    {
        // Recupera los datos de activación y el momento en que se verificó la identidad.
        $activation = $request->session()->get('verified_activation');
        $verifiedAt = (int) $request->session()->get('verified_activation_at', 0);

        // Permite continuar únicamente si la verificación existe y no han transcurrido más de 10 minutos.
        abort_unless(
            is_array($activation) && $verifiedAt > 0 && now()->timestamp - $verifiedAt <= 600,
            403,
            'La verificación venció. Inicia el proceso nuevamente.'
        );

        // Devuelve los datos de la persona verificada.
        return $activation;
    }
}