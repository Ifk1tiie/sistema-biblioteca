<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Activar cuenta - Biblioteca Digital</title>
<style>
*{box-sizing:border-box;font-family:Arial,sans-serif}body{margin:0;min-height:100vh;display:grid;place-items:center;background:linear-gradient(135deg,#0f172a,#1d4ed8);padding:20px}.card{width:100%;max-width:480px;background:white;border-radius:18px;padding:32px;box-shadow:0 20px 50px #0005}h1{margin-top:0;color:#172554}p{color:#64748b;line-height:1.55}label{display:block;font-weight:600;margin:16px 0 7px}input,select{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:9px;font-size:16px}button{width:100%;padding:13px;margin-top:20px;background:#2563eb;color:white;border:0;border-radius:9px;font-weight:bold;cursor:pointer}.error{color:#b91c1c}.status{padding:10px;background:#eff6ff;color:#1e40af;border-radius:8px}.note{font-size:13px}
</style></head><body><main class="card"><h1>Activar cuenta</h1><p>Este registro es exclusivo para estudiantes y docentes previamente inscritos por la administración. Enviaremos un código al correo institucional guardado en tu expediente.</p>
@if(session('status'))<p class="status">{{ session('status') }}</p>@endif
@if($errors->any())<p class="error">{{ $errors->first() }}</p>@endif
<form method="POST" action="{{ route('register.store') }}">@csrf
<label for="person_type">Tipo de cuenta</label><select id="person_type" name="person_type" required><option value="student" @selected(old('person_type')==='student')>Estudiante</option><option value="teacher" @selected(old('person_type')==='teacher')>Docente</option></select>
<label for="identifier">CIP o código de empleado</label><input id="identifier" name="identifier" value="{{ old('identifier') }}" maxlength="40" required autocomplete="off">
<p class="note">El CIP o código solo identifica el expediente. No permite entrar ni crear una cuenta sin verificar el correo institucional registrado previamente.</p>
<button type="submit">Enviar código de verificación</button></form>
<p style="text-align:center;margin-top:22px">¿Ya tienes cuenta? <a href="{{ route('login') }}">Iniciar sesión</a></p></main></body></html>