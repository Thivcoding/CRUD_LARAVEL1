@extends('master')

@section('title', 'Edit Product')
@section('titleHeader', 'Edit Product')

@section('content')
<div class="container-fluid">
    <div class="card w-75 m-auto p-5 px-5 shadow-sm text-light border-0 rounded-3" 
         style="background: linear-gradient(135deg, #0f172a, #1e293b);">
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('update', $product->id) }}" method="POST" enctype="multipart/form-data" id="productForm">
                @csrf
                @method('PUT')

                <div class="row g-2">
                    <!-- Product Name -->
                    <div class="col-md-6">
                        <label for="productName" class="form-label">Product Name</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" 
                               class="form-control bg-dark text-light border-secondary" id="productName" required>
                    </div>

                    <!-- Price -->
                    <div class="col-md-6">
                        <label for="productPrice" class="form-label">Price</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark text-light border-secondary">$</span>
                            <input type="number" step="0.01" min="0" name="price" 
                                   value="{{ old('price', $product->price) }}" 
                                   class="form-control bg-dark text-light border-secondary" id="productPrice" required>
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div class="col-md-6">
                        <label for="productQty" class="form-label">Quantity</label>
                        <input type="number" name="qty" min="0" 
                               value="{{ old('qty', $product->qty) }}" 
                               class="form-control bg-dark text-light border-secondary" id="productQty" required>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label for="productStatus" class="form-label">Status</label>
                        <select name="status" class="form-select bg-dark text-light border-secondary" id="productStatus" required>
                            <option value="1" {{ old('status', $product->status) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', $product->status) == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <label for="productDescription" class="form-label">Description</label>
                        <textarea name="description" class="form-control bg-dark text-light border-secondary" id="productDescription" rows="3" required>{{ old('description', $product->description) }}</textarea>
                    </div>

                    <!-- Image -->
                    <div class="col-12">
                        <label for="productImage" class="form-label">Product Image</label>
                        <input type="file" name="image" class="form-control bg-dark text-light border-secondary" id="productImage" accept="image/*">
                        <div class="mt-2" id="imagePreview">
                            @if($product->image)
                                <img src="{{ asset($product->image) }}" class="img-thumbnail mt-2" style="max-height:150px;">
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="col-12 pt-3 text-end">
                        <a href="{{ route('view') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn ms-3 btn-success">Update Product</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const imagePreview = document.getElementById('imagePreview');
    const productImage = document.getElementById('productImage');

    // Preview Image
    productImage.addEventListener('change', function(e) {
        imagePreview.innerHTML = '';
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.innerHTML = `<img src="${e.target.result}" class="img-thumbnail mt-2" style="max-height:150px;">`;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
