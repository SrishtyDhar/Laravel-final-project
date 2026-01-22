@extends('backend.layout')
@section('backend_content')
    @push('backend_css')
        <style>
            .edit-btn {
                display: inline-flex;
                line-height: 0;
                align-items: center;
            }

            .delete-btn {
                display: inline-flex;
                line-height: 0;
                align-items: center;
            }
            
        </style>
    @endpush
    <div class="container-fluid mt-4">

        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h3 class="fw-bold">All Products</h3>
            <a href="{{ route('dashboard.product.index') }}"><button class="btn btn-primary">Add New One+</button></a>
        </div>


        <div class="container-fluid py-4">
            <div class="card shadow-sm border-0 ">
                <div class="card-body p-0">
                    <div class="table-responsive p-4 m-3">
                        <table class="table table-bordered table-striped mb-0 text-center">
                            <thead class="table">
                                <tr class="text-center">
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Price</th>
                                    <th>Discount Price</th>
                                    <th>Description</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            @forelse ($products as $key=> $product)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $product->title }}</td>
                                    <td>{{ $product->price }}</td>
                                    <td>{{ $product->dis_price }}</td>
                                    <td>{!! $product->description !!}</td>
                                    <td><span
                                            class="badge bg-{{ $product->is_stock == 1 ? 'success' : 'danger' }}">{{ $product->is_stock == 1 ? 'In Stock' : 'Out Of Stock' }}</span>
                                    </td>
                                    <td><span
                                            class="badge bg-{{ $product->status == 1 ? 'success' : 'danger' }}">{{ $product->status == 1 ? 'Active' : 'Inactive' }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('dashboard.product.edit', $product->id) }}"
                                            class="btn btn-outline-primary edit-btn"><iconify-icon
                                                icon="material-symbols:edit-outline-sharp" width="24"
                                                height="24"></iconify-icon></a>

                                        <a href="{{ route('dashboard.product.delete', $product->id) }}"
                                            class="btn btn-outline-danger delete-btn"><iconify-icon
                                                icon="material-symbols:delete-outline" width="24"
                                                height="24"></iconify-icon></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="alert alert-danger d-block mt-3">No Product Found!</div>
                                    </td>
                                </tr>
                            @endforelse
                        </table>
                        {{ $products->links() }}
                    </div>
                </div>
            </div>


        </div>
    </div>
@endsection
@push('backend_js')
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
@endpush
