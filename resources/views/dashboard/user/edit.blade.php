@extends('dashboard.layout.main')
@section('content')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit User Form</h4>
                <form class="forms-sample" action="{{ route('user.update', $data->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="Name"
                            value="{{ old('name', $data->name) }}">
                        @error('name')
                            <span style="color: red;font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="Email"
                            value="{{ old('email', $data->email) }}">
                        @error('email')
                            <span style="color: red;font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" class="form-control" name="phone" id="phone" placeholder="Phone"
                            value="{{ old('phone', $data->phone) }}">
                        @error('phone')
                            <span style="color: red;font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" class="form-control" name="city" id="city" placeholder="City"
                            value="{{ old('city', $data->city) }}">
                        @error('city')
                            <span style="color: red;font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="region">Region</label>
                        <input type="text" class="form-control" name="region" id="region" placeholder="Region"
                            value="{{ old('region', $data->region) }}">
                        @error('region')
                            <span style="color: red;font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" class="form-control" name="address" id="address" placeholder="Full Address"
                            value="{{ old('address', $data->address) }}">
                        @error('address')
                            <span style="color: red;font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-gradient-primary me-2">Update</button>
                    <a class="btn btn-light" href="{{ route('user.index') }}">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection
