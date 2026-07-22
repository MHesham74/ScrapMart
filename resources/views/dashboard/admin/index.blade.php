@extends('dashboard.layout.main')
@section('content')
    @if (Auth::guard('admin')->user())
        <h1 class="mb-3">Welcome {{ Auth::guard('admin')->user()->name }}</h1>
    @endif
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger mb-3">Logout</button>
    </form>
    <a href="{{ route('admin.create') }}" class="btn btn-primary mb-3">Add Admin</a>
    @if (Session::has('success'))
        <div class ="alert alert-success" role="alert">
            {{ Session::get('success') }}
        </div>
    @endif
    @if (Session::has('error'))
        <div class="alert alert-error" role="alert">
            {{ Session::get('error') }}
        </div>
    @endif
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Admin Table</h4>
                </p>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($admins as $admin)
                                <tr>
                                    <td>{{ $admin->name }}</td>
                                    <td>{{ $admin->phone }}</td>
                                    <td>{{ $admin->email }}</td>
                                    <td>
                                        @if (auth()->guard('admin')->user()->id == $admin->id)
                                            <a href="{{ route('admin.edit', $admin->id) }}"
                                                class="btn btn-sm btn-warning">Edit</a>
                                        @endif
                                        <form action="{{ route('admin.destroy', $admin->id) }}" method="POST"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center">No data to show </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
