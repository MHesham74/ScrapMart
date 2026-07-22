@extends('dashboard.layout.main')
@section('content')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Admin form</h4>
                <form class="forms-sample" action="{{ route('admin.update', $data->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="Name"
                            value="{{ old('name', $data->name) }}">
                    </div>
                    @error('name')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror

                    <div class="form-group">
                        <label for="phone">phone</label>
                        <input type="text" class="form-control" name="phone" id="phone" placeholder="phone"
                            value="{{ old('phone', $data->phone) }}">
                    </div>
                    @error('phone')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror

                    <div class="form-group">
                        <label for="exampleInputEmail3">Email address</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="Email"
                            value="{{ old('email', $data->email) }}">
                    </div>
                    @error('email')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror

                    <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                    <a class="btn btn-light" href="{{ route('admin.index') }}">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection
