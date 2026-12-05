
{{-- Display success message --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Display validation errors --}}
@if($errors->any())
    <div class="alert alert-danger">
        <strong>Something went wrong!</strong>

        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
