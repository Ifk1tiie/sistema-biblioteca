<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Verificar código - Biblioteca Digital</title>
<style>
*{box-sizing:border-box;font-family:Arial,sans-serif}body{margin:0;min-height:100vh;display:grid;place-items:center;background:#0f172a;padding:20px}.card{width:100%;max-width:430px;background:white;border-radius:18px;padding:32px;box-shadow:0 20px 50px #0005}h1{margin-top:0;color:#172554}p{color:#64748b;line-height:1.5}label{display:block;font-weight:600;margin:18px 0 7px}input{width:100%;padding:13px;border:1px solid #cbd5e1;border-radius:9px;font-size:20px;letter-spacing:5px;text-align:center}button{width:100%;padding:13px;margin-top:18px;background:#2563eb;color:white;border:0;border-radius:9px;font-weight:bold;cursor:pointer}.error{color:#b91c1c}.status{padding:10px;background:#eff6ff;color:#1e40af;border-radius:8px}
</style></head><body><main class="card"><h1>Verifica tu correo</h1><p>Ingresa el código de seis dígitos enviado al correo institucional registrado por la biblioteca. El código vence en 10 minutos.</p>
@if(session('status'))<p class="status">{{ session('status') }}</p>@endif
@if($errors->any())<p class="error">{{ $errors->first() }}</p>@endif
<form method="POST" action="{{ route('register.verify.store') }}">@csrf<label for="code">Código de verificación</label><input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" required autofocus><button type="submit">Verificar código</button></form>
</main></body></html>