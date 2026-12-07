@if (session('success'))
    <p role="status" style="background:var(--surface-soft); border:1px solid var(--border); padding:12px; border-radius:9px;">
        {{ session('success') }}
    </p>
@endif

@if (session('error'))
    <p role="alert" style="border:1px solid var(--danger); padding:12px; border-radius:9px;">{{ session('error') }}</p>
@endif

@if ($errors->any())
    <div role="alert" style="border:1px solid var(--danger); padding:12px; border-radius:9px; margin-bottom:16px;">
        <ul style="margin:0; padding-left:20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
