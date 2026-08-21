@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <div class="font-weight-bold mb-1">Please correct the highlighted fields.</div>
        <ul class="mb-0 pl-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
