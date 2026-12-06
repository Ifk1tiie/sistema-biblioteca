@foreach($errors->all() as $error)<p style="color:#b91c1c">{{ $error }}</p>@endforeach
<div style="display:grid;gap:12px;max-width:600px;background:white;padding:18px;border-radius:12px;margin:16px 0">
<label>CIP<input required name="cip" value="{{ old('cip',$student->cip) }}" style="display:block;width:100%;padding:10px"></label>
<label>Nombres<input required name="first_name" value="{{ old('first_name',$student->first_name) }}" style="display:block;width:100%;padding:10px"></label>
<label>Apellidos<input required name="last_name" value="{{ old('last_name',$student->last_name) }}" style="display:block;width:100%;padding:10px"></label>
<label>Fecha de nacimiento<input type="date" name="birth_date" value="{{ old('birth_date',$student->birth_date?->format('Y-m-d')) }}" style="display:block;padding:10px"></label>
<label>Carrera<input required name="career" value="{{ old('career',$student->career) }}" style="display:block;width:100%;padding:10px"></label>
<label>Correo institucional<input type="email" required name="email" value="{{ old('email',$student->email) }}" placeholder="estudiante@institucion.edu" style="display:block;width:100%;padding:10px"></label>
<label>Cuenta de usuario (opcional)<select name="user_id" style="display:block;width:100%;padding:10px"><option value="">Sin vincular (el estudiante activará su cuenta por correo)</option>@foreach($users as $user)<option value="{{ $user->id }}" @selected((string)old('user_id',$student->user_id)===(string)$user->id)>{{ $user->name }} — {{ $user->email }}</option>@endforeach</select></label>
</div>