@extends('dashboard.layout.main')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Manage Categories</h3>
        <a href="{{ route('category.create') }}" class="btn btn-dark"> + Add New Category</a>
    </div>

    @if (Session::has('success'))
        <div class="alert alert-success" role="alert">
            {{ Session::get('success') }}
        </div>
    @endif
    @if (Session::has('error'))
        <div class="alert alert-danger" role="alert">
            {{ Session::get('error') }}
        </div>
    @endif

    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <ul class="nav nav-pills mb-4" id="category-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active btn btn-outline-dark me-2" id="active-tab" data-bs-toggle="pill"
                            href="#active-categories" role="tab" aria-controls="active-categories" aria-selected="true">
                            <i class="mdi mdi-view-grid"></i> Active Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-secondary" id="trashed-tab" data-bs-toggle="pill"
                            href="#trashed-categories" role="tab" aria-controls="trashed-categories"
                            aria-selected="false">
                            <i class="mdi mdi-delete"></i> Trashed
                        </a>
                    </li>
                </ul>

                <div class="tab-content" id="category-tabs-content">

                    <div class="tab-pane fade show active" id="active-categories" role="tabpanel"
                        aria-labelledby="active-tab">
                        <div class="table-responsive">
                            <table class="table table-hover text-center">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Category Name</th>
                                        <th>Coin Factor</th>
                                        <th>Created By</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($data as $category)
                                        <tr>
                                            <td>{{ $category->id }}</td>
                                            <td>{{ $category->name }}</td>
                                            <td>{{ $category->coin_factor }} <i class="mdi mdi-coin text-warning"></i></td>
                                            <td>{{ $category->admin->name ?? 'null' }}</td>
                                            <td>
                                                <a href="{{ route('category.edit', $category->id) }}"
                                                    class="btn btn-sm btn-warning">Edit</a>
                                                <form action="{{ route('category.destroy', $category->id) }}" method="POST"
                                                    style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center font-weight-bold">No active categories
                                                found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="trashed-categories" role="tabpanel" aria-labelledby="trashed-tab">
                        <div class="table-responsive">
                            <table class="table table-hover text-center">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Category Name</th>
                                        <th>Deleted At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($trashedData as $category)
                                        <tr>
                                            <td>{{ $category->id }}</td>
                                            <td>{{ $category->name }}</td>
                                            <td>{{ $category->deleted_at->format('Y-m-d H:i') }}</td>
                                            <td>
                                                <form action="{{ route('category.restore', $category->id) }}"
                                                    method="POST" style="display:inline-block;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success">Restore</button>
                                                </form>
                                                <form action="{{ route('category.forceDelete', $category->id) }}"
                                                    method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-dark"
                                                        onclick="return confirm('Are you sure? This will permanently delete the category!')">Hard
                                                        Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center font-weight-bold">No trashed categories
                                                found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
