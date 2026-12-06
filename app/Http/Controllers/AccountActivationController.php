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
    public function show()
    {
        return view('auth.register');
    }

    public function sendCode(Request $request)
    {
        $personType = $request->input('person_type');
        $documentType = $request->input('document_type');

        if ($personType === 'student') {
            $request->merge([
                'identifier' => Student::normalizeDocumentNumber((string) $request->input('identifier', '')),
            ]);
        }

        $identifierRules = ['required', 'string', 'max:40'];

        if ($personType === 'student') {
            $identifierRules[] = Student::documentNumberFormatRule(
                is_string($documentType) ? $documentType : null
            );
        } else {
            $identifierRules[] = 'regex:/^[A-Za-z0-9-]{3,30}$/';
        }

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

        $code = (string) random_int(100000, 999999);

        DB::table('account_activation_codes')
            ->where('person_type', $data['person_type'])
            ->where('person_id', $person->id)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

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
            Mail::raw(
                "Tu código para activar la cuenta de Biblioteca Digital es: {$code}\n\nVence en 10 minutos. Si no solicitaste este código, ignora este mensaje.",
                function ($message) use ($person) {
                    $message->to($person->email)->subject('Código de activación - Biblioteca Digital');
                }
            );
        } catch (\Throwable $exception) {
            DB::table('account_activation_codes')->where('id', $challengeId)->update(['used_at' => now()]);
            report($exception);

            return back()->withErrors(['identifier' => 'No se pudo enviar el correo. Contacta al administrador.']);
        }

        $request->session()->put('activation_challenge_id', $challengeId);
        $request->session()->forget(['verified_activation', 'verified_activation_at']);

        return redirect()->route('register.verify')->with('status', 'Si los datos corresponden a un registro habilitado, enviaremos un código al correo institucional registrado.');
    }

    public function showVerify(Request $request)
    {
        abort_unless($request->session()->has('activation_challenge_id'), 403);

        return view('auth.verify');
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => ['required', 'digits:6']]);

        $challenge = DB::table('account_activation_codes')
            ->where('id', $request->session()->get('activation_challenge_id'))
            ->first();

        if (!$challenge || $challenge->used_at || now()->greaterThan($challenge->expires_at) || $challenge->attempts >= 5) {
            $request->session()->forget('activation_challenge_id');

            return redirect()->route('register')->withErrors(['identifier' => 'El código venció o ya no es válido. Solicita uno nuevo.']);
        }

        if (!Hash::check($request->code, $challenge->code_hash)) {
            DB::table('account_activation_codes')->where('id', $challenge->id)->increment('attempts');

            return back()->withErrors(['code' => 'El código ingresado no es correcto.']);
        }

        DB::table('account_activation_codes')->where('id', $challenge->id)->update(['used_at' => now()]);
        $request->session()->put('verified_activation', [
            'person_type' => $challenge->person_type,
            'person_id' => $challenge->person_id,
        ]);
        $request->session()->put('verified_activation_at', now()->timestamp);
        $request->session()->forget('activation_challenge_id');

        return redirect()->route('register.password');
    }

    public function showPassword(Request $request)
    {
        $this->ensureVerified($request);

        return view('auth.set-password');
    }

    public function complete(Request $request)
    {
        $activation = $this->ensureVerified($request);

        $data = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        $user = DB::transaction(function () use ($activation, $data) {
            if ($activation['person_type'] === 'student') {
                $person = Student::whereKey($activation['person_id'])->lockForUpdate()->firstOrFail();
                $roleName = 'Estudiante';
            } else {
                $person = Teacher::whereKey($activation['person_id'])->lockForUpdate()->firstOrFail();
                $roleName = 'Docente';
            }

            if ($person->user_id || blank($person->email)) {
                abort(403, 'Este registro ya tiene una cuenta o no está habilitado.');
            }

            if (User::where('email', $person->email)->exists()) {
                abort(422, 'El correo institucional ya está asociado a otra cuenta. Contacta al administrador.');
            }

            $user = User::create([
                'name' => trim($person->first_name.' '.$person->last_name),
                'email' => $person->email,
                'email_verified_at' => now(),
                'password' => $data['password'],
            ]);

            $role = Role::firstOrCreate(
                ['name' => $roleName],
                ['description' => $roleName === 'Estudiante' ? 'Cuenta personal de estudiante' : 'Cuenta personal de docente']
            );
            $permission = Permission::firstOrCreate(
                ['name' => 'ver_libros'],
                ['description' => 'Consultar y buscar libros del catálogo']
            );
            $role->permissions()->syncWithoutDetaching([$permission->id]);
            $user->roles()->sync([$role->id]);

            $person->user_id = $user->id;
            $person->save();

            return $user;
        });

        $request->session()->forget(['verified_activation', 'verified_activation_at']);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Tu cuenta fue activada correctamente.');
    }

    private function ensureVerified(Request $request): array
    {
        $activation = $request->session()->get('verified_activation');
        $verifiedAt = (int) $request->session()->get('verified_activation_at', 0);

        abort_unless(
            is_array($activation) && $verifiedAt > 0 && now()->timestamp - $verifiedAt <= 600,
            403,
            'La verificación venció. Inicia el proceso nuevamente.'
        );

        return $activation;
    }
}
