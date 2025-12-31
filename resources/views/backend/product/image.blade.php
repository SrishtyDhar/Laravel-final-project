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

            .custom-input,
            .custom-select,
            .custom-textarea {
                background: #F7F9FC;
                border: 1px solid #e0e6f7;
                border-radius: 12px;
                padding: 12px 16px;
                font-size: 15px;
                width: 100%;
                transition: 0.2s;
                box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.04);
            }

            /* Placeholder */
            .custom-input::placeholder,
            .custom-textarea::placeholder {
                color: #8d8c8c;
            }

            /* Focus Effect */
            .custom-input:focus,
            .custom-select:focus,
            .custom-textarea:focus {
                border-color: #0d6efd;
                box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
            }

            /* Select dropdown height */
            .custom-select {
                height: 46px;
                line-height: 46px;
            }

            /* Textarea style */
            .custom-textarea {
                min-height: 160px;
                resize: vertical;
            }

            /* select2 */
            .select2-container {
                height: 76px;
            }

            .select2-container--default .select2-selection--single {
                background: #F7F9FC;
                border: 1px solid #e0e6f7;
                border-radius: 10px;
                padding: 7px 12px;
                font-size: 14px;
                transition: 0.2s ease-in-out;
                box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.08);
                height: 100%;
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                color: #5c5757;
                line-height: 60px;
                font-size: 18px;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow b {
                top: 150%;
            }
        </style>
    @endpush

    <div class="container-fluid mt-4">

        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h3 class="fw-bold">Product Add+</h3>
            <a href="{{ route('dashboard.product.image.show') }}"><button class="btn btn-primary">Show All Products</button></a>
        </div>

        <div class="container-fluid py-4">

            <!-- Product Form Card -->
            <div class="card shadow border-0 rounded-4 p-4">
                <form action="{{ route('dashboard.product.image.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row ">
                        <div class="col-lg-6">
                            <label for="image" class="mb-2">Image Upload</label>
                            <input name="images[]" multiple type="file">
                             @error('images')
                                <p class="text-danger mt-2" >{{$message}}</p>
                            @enderror
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label custom-label">Category selection</label>
                            <select name="product_id" class="js-example-basic-single form-control form-input" >
                                <option value="" selected disabled>--Select Image--</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->title }}</option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <p class="text-danger mt-2" >{{$message}}</p>
                            @enderror

                            <!-- Submit -->
                            <div class="mt-4 text-end">
                                <button type="submit" class="btn btn-success btn-lg w-25 px-4">
                                    <span class="up-btn">
                                        Upload</span>
                                </button>
                            </div>

                        </div>
                    </div>






                </form>
            </div>
        </div>


    </div>
@endsection
@push('backend_js')
    <!-- iconify -->
    <script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>

    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });
    </script>

    <!-- Filepond -->
    <script src="https://unpkg.com/filepond@^4/dist/filepond.js"></script>
    <script>
        // Get a reference to the file input element
        const inputElement = document.querySelector('input[type="file"]');

        // Create a FilePond instance
        const pond = FilePond.create(inputElement, {
            storeAsFile: true,
            allowMultiple: true,
        });
    </script>
@endpush
