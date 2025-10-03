@extends('master')

@section('title', 'Add Product')
@section('titleHeader', 'Add Products')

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

            <form action="{{ route('addProduct') }}" method="POST" enctype="multipart/form-data" id="productForm">
                @csrf
                <div class="row g-2">
                    <!-- Product Name -->
                    <div class="col-md-6">
                        <label for="productName" class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control bg-dark text-light border-secondary" id="productName" placeholder="e.g., Wireless Headphones" required>
                    </div>

                    <!-- Price -->
                    <div class="col-md-6">
                        <label for="productPrice" class="form-label">Price</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark text-light border-secondary">$</span>
                            <input type="number" name="price" class="form-control bg-dark text-light border-secondary" id="productPrice" placeholder="0.00" step="0.01" min="0" required>
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div class="col-md-6">
                        <label for="productQty" class="form-label">Quantity</label>
                        <input type="number" name="qty" class="form-control bg-dark text-light border-secondary" id="productQty" placeholder="e.g., 100" min="0" required>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label for="productStatus" class="form-label">Status</label>
                        <select name="status" class="form-select bg-dark text-light border-secondary" id="productStatus" required>
                            <option value="" selected disabled>Select status</option>
                            <option value="1">Active</option>
                            <option value="0">Inctive</option>
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <label for="productDescription" class="form-label">Description</label>
                        <textarea name="description" class="form-control bg-dark text-light border-secondary" id="productDescription" rows="3" placeholder="Enter product description..." required></textarea>
                    </div>

                    <!-- Image -->
                    <div class="col-12">
                        <label for="productImage" class="form-label">Product Image</label>
                        <input type="file" name="image" class="form-control bg-dark text-light border-secondary" id="productImage" accept="image/*">
                        <div class="mt-2" id="imagePreview"></div>
                    </div>

                    <!-- Actions -->
                    <div class="col-12 pt-3 text-end">
                        <button type="reset" class="btn btn-secondary" id="cancelBtn">Cancel</button>
                        <button type="submit" name="btn" value="Add Product" class="btn ms-3 btn-primary">Add Product</button>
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
