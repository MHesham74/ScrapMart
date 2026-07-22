@extends('dashboard.layout.main')
@section('content')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Product form</h4>
                <form class="forms-sample" action="{{ route('product.update', $product->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" value="{{ old('name', $product->name) }}" class="form-control" name="name"
                            id="name" placeholder="Name">
                        @error('name')
                            <span style="color: red;font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" name="description" id="description" rows="4" placeholder="Product Description">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <span style="color: red;font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="price">Price</label>
                        <input type="number" step="0.01" value="{{ old('price', $product->price) }}"
                            class="form-control" name="price" id="price" placeholder="Price">
                        @error('price')
                            <span style="color: red;font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" value="{{ old('quantity', $product->quantity) }}" class="form-control"
                            name="quantity" id="quantity" placeholder="Quantity">
                        @error('quantity')
                            <span style="color: red;font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="unit">Unit (e.g. kg, piece)</label>
                        <input type="text" value="{{ old('unit', $product->unit) }}" class="form-control" name="unit"
                            id="unit" placeholder="Unit">
                        @error('unit')
                            <span style="color: red;font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select class="form-control" name="category_id" id="category_id">
                            <option value="">Select Category</option>
                            @if (isset($categories))
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @error('category_id')
                            <span style="color: red;font-size:12px">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Images Upload (Leave empty to keep current images)</label>
                        <input type="file" name="images[]" multiple class="form-control" accept="image/*">

                        @error('images')
                            <span style="color: red;font-size:12px; display:block;">{{ $message }}</span>
                        @enderror

                        @if ($errors->has('images.*'))
                            @foreach ($errors->get('images.*') as $errorsArray)
                                @foreach ($errorsArray as $error)
                                    <span style="color: red;font-size:12px; display:block;">{{ $error }}</span>
                                @endforeach
                            @endforeach
                        @endif
                    </div>

                    <button type="submit" class="btn btn-gradient-primary me-2">Update</button>
                    <a class="btn btn-light" href="{{ route('product.index') }}">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection
