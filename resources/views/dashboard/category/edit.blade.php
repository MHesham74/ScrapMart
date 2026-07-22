@extends('dashboard.layout.main')
@section('content')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Category form</h4>
                <form class="forms-sample" action="{{ route('category.update', $data->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" value="{{ $data->name }}" class="form-control" name="name" id="name"
                            placeholder="Name">
                    </div>
                    @error('name')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                    <a class="btn btn-light" href="{{ route('category.index') }}">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection
