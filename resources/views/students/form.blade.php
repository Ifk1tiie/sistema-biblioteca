@foreach($errors->all() as $error)
    <p style="color:#b91c1c;margin:0 0 8px">{{ $error }}</p>
@endforeach

<div style="display:grid;gap:14px;max-width:650px;background:#fffaf3;padding:20px;border:1px solid #ddcbbb;border-radius:12px;margin:16px 0">
    <div>
        <label for="document_type" style="display:block;font-weight:600;margin-bottom:6px">Tipo de documento</label>
        <select id="document_type" name="document_type" required style="display:block;width:100%;padding:10px">
            @foreach($documentTypes as $value => $label)
                <option value="{{ $value }}" @selected(old('document_type', $student->document_type ?? 'panamanian_id') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="document_number" style="display:block;font-weight:600;margin-bottom:6px">Número de documento</label>
        <input
            id="document_number"
            type="text"
            name="document_number"
            value="{{ old('document_number', $student->document_number ?? $student->cip) }}"
            maxlength="40"
            placeholder="Ejemplo: 8-999-1234"
            autocomplete="off"
            required
            style="display:block;width:100%;padding:10px"
        >
        <small id="document_hint" style="display:block;color:#76565a;margin-top:5px">
            Escribe el número exactamente como aparece en tu documento.
        </small>
    </div>

    <label style="display:block;font-weight:600">
        Primer nombre
        <input type="text" required name="first_name" value="{{ old('first_name', $student->first_name) }}" maxlength="100" style="display:block;width:100%;padding:10px">
    </label>

    <label style="display:block;font-weight:600">
        Segundo nombre
        <input type="text" name="middle_name" value="{{ old('middle_name', $student->middle_name) }}" maxlength="100" style="display:block;width:100%;padding:10px">
    </label>

    <label style="display:block;font-weight:600">
        Primer apellido
        <input type="text" required name="last_name" value="{{ old('last_name', $student->last_name) }}" maxlength="100" style="display:block;width:100%;padding:10px">
    </label>

    <label style="display:block;font-weight:600">
        Segundo apellido
        <input type="text" name="second_last_name" value="{{ old('second_last_name', $student->second_last_name) }}" maxlength="100" style="display:block;width:100%;padding:10px">
    </label>

    <label style="display:block;font-weight:600">
        Fecha de nacimiento
        <input type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date?->format('Y-m-d')) }}" max="{{ now()->toDateString() }}" style="display:block;width:100%;padding:10px">
    </label>

    <div>
        <label for="faculty_id" style="display:block;font-weight:600;margin-bottom:6px">Facultad</label>
        <select id="faculty_id" name="faculty_id" required style="display:block;width:100%;padding:10px">
            <option value="">Selecciona una facultad</option>
            @foreach($faculties as $faculty)
                <option value="{{ $faculty->id }}" @selected((string)old('faculty_id', $student->faculty_id) === (string)$faculty->id)>
                    {{ $faculty->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="career_id" style="display:block;font-weight:600;margin-bottom:6px">Carrera</label>
        <select id="career_id" name="career_id" required disabled style="display:block;width:100%;padding:10px">
            <option value="">Primero selecciona una facultad</option>
            @foreach($faculties as $faculty)
                @foreach($faculty->careers as $career)
                    <option
                        value="{{ $career->id }}"
                        data-faculty="{{ $faculty->id }}"
                        @selected((string)old('career_id', $student->career_id) === (string)$career->id)
                    >
                        {{ $career->name }}
                    </option>
                @endforeach
            @endforeach
        </select>
        <small style="display:block;color:#76565a;margin-top:5px">
            Solo aparecerán las carreras de la facultad seleccionada.
        </small>
    </div>

    <label style="display:block;font-weight:600">
        Correo institucional
        <input type="email" required name="email" value="{{ old('email', $student->email) }}" maxlength="191" placeholder="estudiante@institucion.edu" style="display:block;width:100%;padding:10px">
    </label>

    <label style="display:block;font-weight:600">
        Cuenta de usuario (opcional)
        <select name="user_id" style="display:block;width:100%;padding:10px">
            <option value="">Sin vincular (el estudiante activará su cuenta por correo)</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" @selected((string)old('user_id', $student->user_id) === (string)$user->id)>
                    {{ $user->name }} — {{ $user->email }}
                </option>
            @endforeach
        </select>
    </label>

    <input type="hidden" name="document_verified" value="0">
    <label style="display:flex;align-items:flex-start;gap:10px;font-weight:600">
        <input
            type="checkbox"
            name="document_verified"
            value="1"
            @checked((bool)old('document_verified', $student->document_verified_at !== null))
            style="width:18px;height:18px;margin-top:2px"
        >
        <span>He comprobado el documento original y confirmo que corresponde al estudiante.</span>
    </label>

    <p style="margin:0;color:#76565a;font-size:13px;line-height:1.5">
        El formato se valida automáticamente y no se permiten documentos duplicados. La autenticidad debe comprobarla el administrador revisando el documento original. Sin esa revisión, el estudiante no podrá activar su cuenta.
    </p>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const facultySelect = document.getElementById('faculty_id');
    const careerSelect = document.getElementById('career_id');
    const documentType = document.getElementById('document_type');
    const documentNumber = document.getElementById('document_number');
    const documentHint = document.getElementById('document_hint');

    if (!facultySelect || !careerSelect || !documentType || !documentNumber || !documentHint) {
        return;
    }

    function filterCareers(resetSelection) {
        const facultyId = facultySelect.value;
        let hasCareers = false;

        Array.from(careerSelect.options).forEach(function (option) {
            if (!option.value) return;

            const matches = option.dataset.faculty === facultyId;
            option.hidden = !matches;
            option.disabled = !matches;
            if (matches) hasCareers = true;
        });

        const selectedOption = careerSelect.selectedOptions[0];

        if (resetSelection || !selectedOption || selectedOption.disabled) {
            careerSelect.value = '';
        }

        careerSelect.disabled = !facultyId || !hasCareers;
        careerSelect.options[0].textContent = facultyId
            ? (hasCareers ? 'Selecciona una carrera' : 'No hay carreras disponibles')
            : 'Primero selecciona una facultad';
    }

    const documentHints = {
        panamanian_id: {
            placeholder: 'Ejemplo: 8-999-1234',
            pattern: '^(?:[0-9]{1,2}-[0-9]{1,4}-[0-9]{1,6}|(?:PE|N|PI|AV|NT|OP)-[A-Z0-9-]{4,25})$',
            hint: 'Cédula panameña: utiliza el formato con guiones que aparece en el documento.'
        },
        cedula_e: {
            placeholder: 'Ejemplo: E-8-123-456',
            pattern: '^E-[A-Z0-9-]{4,25}$',
            hint: 'Cédula E: escribe la letra E y el número que aparece en el documento.'
        },
        foreign_id: {
            placeholder: 'Número del documento nacional',
            pattern: '^[A-Z0-9][A-Z0-9-]{4,29}$',
            hint: 'Documento nacional extranjero: entre 5 y 30 letras o números; se permiten guiones.'
        },
        passport: {
            placeholder: 'Número de pasaporte',
            pattern: '^[A-Z0-9][A-Z0-9-]{4,29}$',
            hint: 'Pasaporte: entre 5 y 30 letras o números; se permiten guiones.'
        },
        residence_card: {
            placeholder: 'Número de carné de residencia',
            pattern: '^[A-Z0-9][A-Z0-9-]{4,29}$',
            hint: 'Carné de residencia: entre 5 y 30 letras o números; se permiten guiones.'
        }
    };

    function updateDocumentHint() {
        const selected = documentHints[documentType.value] || documentHints.panamanian_id;
        documentNumber.placeholder = selected.placeholder;
        documentNumber.pattern = selected.pattern;
        documentNumber.title = selected.hint;
        documentHint.textContent = selected.hint;
    }

    facultySelect.addEventListener('change', function () {
        filterCareers(true);
    });

    documentType.addEventListener('change', updateDocumentHint);

    documentNumber.addEventListener('input', function () {
        documentNumber.value = documentNumber.value.toUpperCase().replace(/\s+/g, '');
    });

    filterCareers(false);
    updateDocumentHint();
});
</script>
