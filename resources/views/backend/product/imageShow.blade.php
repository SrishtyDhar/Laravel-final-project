@extends('backend.layout')
@section('backend_content')
    @push('backend_css')
        <!-- Select2 -->
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <!-- Filepond -->
        <link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet" />
        <style>
            .form-label {
                color: #1b1b1b;
            }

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

            .tab {
                line-height: 5;
                align-items: center;
            }
        </style>
    @endpush

    <div class="container-fluid mt-4">

        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h3 class="fw-bold">Product Image+</h3>
            <a href="{{ route('dashboard.product.show') }}"><button class="btn btn-primary">Show All</button></a>
        </div>

        <div class="container-fluid py-4">
            <div class="card shadow-sm border-0 ">
                <div class="card-body p-0">
                    <div class="table-responsive p-4 m-3">
                        <table class="table table-responsive table-bordered table-striped text-center">
                            <tr class="text-center">
                                <th>#</th>
                                <th>Product Name</th>
                                <th>Product Image</th>
                                <th>Action</th>
                            </tr>
                            @foreach ($images as $key => $image)
                                <tr>
                                    <td class="tab">{{ ++$key }}</td>
                                    <td class="tab">{{ $image->title }}</td>
                                    <td class="tab">
                                        @if ($image->images)
                                            @forelse ($image->images as $child)
                                                <img width="80px" src="{{ asset('storage/product/' . $child->image) }}"
                                                    alt="">
                                            @empty
                                                <p>No image found</p>
                                            @endforelse
                                        @endif
                                    </td>
                                    <td class="tab">
                                        <a href="{{ route('dashboard.product.image.edit', $image->id) }}"class="btn btn-outline-primary edit-btn"><iconify-icon
                                                icon="material-symbols:edit-outline-sharp" width="24"
                                                height="24"></iconify-icon>
                                        </a>

                                        <a href=""class="btn btn-outline-danger delete-btn"><iconify-icon
                                                icon="material-symbols:delete-outline" width="24"
                                                height="24"></iconify-icon>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
@push('backend_js')
    <script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>
@endpush
