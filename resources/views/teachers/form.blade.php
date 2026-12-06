@foreach($errors->all() as $error)<p style="color:#b91c1c">{{ $error }}</p>@endforeach
<div style="display:grid;gap:12px;max-width:600px;background:white;padding:18px;border-radius:12px;margin:16px 0">
<label>Código de empleado<input required name="employee_code" value="{{ old('employee_code',$teacher->employee_code) }}" style="display:block;width:100%;padding:10px"></label>
<label>Nombres<input required name="first_name" value="{{ old('first_name',$teacher->first_name) }}" style="display:block;width:100%;padding:10px"></label>
<label>Apellidos<input required name="last_name" value="{{ old('last_name',$teacher->last_name) }}" style="display:block;width:100%;padding:10px"></label>
<label>Especialidad<input name="specialty" value="{{ old('specialty',$teacher->specialty) }}" style="display:block;width:100%;padding:10px"></label>
<label>Correo institucional<input type="email" required name="email" value="{{ old('email',$teacher->email) }}" style="display:block;width:100%;padding:10px"></label>
<label>Cuenta de usuario (opcional)<select name="user_id" style="display:block;width:100%;padding:10px"><option value="">Sin vincular</option>@foreach($users as $user)<option value="{{ $user->id }}" @selected((string)old('user_id',$teacher->user_id)===(string)$user->id)>{{ $user->name }} — {{ $user->email }}</option>@endforeach</select></label>
</div>