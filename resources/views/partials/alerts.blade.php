@if (session('success'))
    <div class="alert alert-success mb-0" role="status">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger mb-0" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
