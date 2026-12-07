@push('styles')
    <style>
        .academic-profile-form label { display: block; font-weight: 600; margin-bottom: 6px; }
        .academic-profile-form input, .academic-profile-form select { width: 100%; padding: 10px 12px; border: 1px solid var(--border); }
    </style>
@endpush


<div style="max-width:760px; margin:0 auto;">
    <div class="toolbar" style="justify-content:space-between; margin-bottom:18px;">
        <h1 style="margin:0;">{{ $heading }}</h1>
        <a href="{{ route($module.'.index') }}" class="btn btn-gray">Volver</a>
    </div>

    @include('layouts.profile-messages')

    @if ($accounts->isEmpty())
        <p>Se necesita una cuenta sin otra ficha de {{ $profileLabel }} vinculada.</p>
        @if ($navPermissions->contains('gestionar_usuarios'))
            <a href="{{ route('users.create') }}" class="btn">Crear cuenta de usuario</a>
        @endif
    @else
        <form class="academic-profile-form" action="{{ $profile->exists ? route($module.'.update', $profile) : route($module.'.store') }}" method="POST"
              style="background:#fff; border:1px solid #ddcbbb; border-radius:14px; padding:24px;">
            @csrf
            @if ($profile->exists)
                @method('PUT')
            @endif

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(min(100%, 230px), 1fr)); gap:16px;">
                <div>
                    <label for="user_id">Cuenta de usuario</label>
                    <select id="user_id" name="user_id" required>
                        <option value="">Selecciona una cuenta</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}" @selected(in_array(old('user_id', $profile->user_id), [$account->id, (string) $account->id], true))>
                                {{ $account->name }} ({{ $account->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                @foreach ([
                    'cip' => ['CIP', 40, true],
                    'first_name' => ['Primer nombre', 100, true],
                    'middle_name' => ['Segundo nombre (opcional)', 100, false],
                    'first_surname' => ['Primer apellido', 100, true],
                    'second_surname' => ['Segundo apellido (opcional)', 100, false],
                ] + $profileFields as $field => [$label, $limit, $required])
                    @php($value = old($field, $profile->$field))
                    <div>
                        <label for="{{ $field }}">{{ $label }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="text" maxlength="{{ $limit }}"
                               value="{{ is_scalar($value) ? $value : '' }}" @required($required)>
                    </div>
                @endforeach

                <div>
                    <label for="birth_date">Fecha de nacimiento</label>
                    @php($birthDate = old('birth_date', $profile->birth_date?->toDateString()))
                    <input id="birth_date" name="birth_date" type="date" max="{{ today()->subDay()->toDateString() }}"
                           value="{{ is_scalar($birthDate) ? $birthDate : '' }}" required>
                </div>
            </div>

            <div class="toolbar" style="justify-content:flex-end; margin-top:20px;">
                <a href="{{ route($module.'.index') }}" class="btn btn-gray">Cancelar</a>
                <button type="submit" class="btn">Guardar ficha</button>
            </div>
        </form>
    @endif
</div>
