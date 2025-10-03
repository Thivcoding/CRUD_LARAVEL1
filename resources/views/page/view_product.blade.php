@extends('master')
@section('title','Table Product')
@section('titleHeader','Table Product')
@section('content')

<div class="container mt-4">

    <!-- Flash Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Table Card -->
    <div class="card overflow-hidden shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle table-striped">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th width="200">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $pro)
                        <tr>
                            <td>{{ $pro->id }}</td>
                            <td>
                                <img src="{{ $pro->image }}" alt="{{ $pro->name }}" 
                                     class="img-thumbnail" style="width:80px; height:80px; object-fit:contain;">
                            </td>
                            <td>{{ $pro->name }}</td>
                            <td><span class="fw-bold text-success">${{ $pro->price }}</span></td>
                            <td>
                                <a href="{{ route('edit', $pro->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <!-- Delete Form -->
                                <form action="{{ route('destroy', $pro->id) }}" method="POST" 
                                      class="d-inline deleteForm">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $products->links() }}
    </div>
</div>

<!-- JQuery + SweetAlert2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function(){
    // SweetAlert2 Delete Confirmation
    $('.deleteForm').submit(function(e){
        e.preventDefault(); // Stop default form submission
        
        let form = this;

        Swal.fire({
            title: 'Are you sure?',
            text: "This product will be deleted permanently!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if(result.isConfirmed){
                form.submit(); // Submit form if confirmed
            }
        });
    });
});
</script>

@endsection
