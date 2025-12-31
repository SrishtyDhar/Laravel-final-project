@extends('backend.layout')
@section('backend_content')
    @push('backend_css')
        <link rel="stylesheet" href="{{ asset('build/assets/CSS/rte_theme_default.css') }}">
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <style>
            .form-label {
                color: #0d47a1;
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

            /* Rich-Editor */
            .rte-modern.rte-desktop.rte-toolbar-default {
                margin: 0;

            }

            /* select2 */
            .select2-container {
                height: 49px;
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
                color: #000000;
                line-height: 35px;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow b {
                top: 90%;
            }

            /* button */
            .up-btn {
                display: inline-flex;
                line-height: 0;
                align-items: center;
            }
        </style>
    @endpush

    <div class="container-fluid mt-4">

        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h3 class="fw-bold">Product Edit</h3>
            <a href="{{ route('dashboard.product.show') }}"><button class="btn btn-primary">Show All Products</button></a>
        </div>

        <div class="container-fluid py-4">

            <!-- Product Form Card -->
            <div class="card shadow border-0 rounded-4 p-4">
                <form action="{{ route('dashboard.product.update',$edit_product->id) }}" method="POST">
                    @csrf
                    @method('put')

                    <div class="row g-4">

                        <!-- Product Title -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Product Title</label>
                            <input value="{{ $edit_product->title }}" type="text" name="title" class="custom-input" placeholder="Enter product title">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category Id</label>
                            <select class="custom-input js-example-basic-single " name="state">
                                <option value="" selected disabled>--Select--</option>
                                @foreach ($categories as $category)
                                    <option {{ $category->id == $edit_product->category_id ? 'selected' : ''  }} value="{{ $category->id }}">{{ $category->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Price -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Price</label>
                            <input value="{{ $edit_product->price }}" type="number" name="price" class="custom-input" placeholder="0.00">
                        </div>

                        <!-- Discount Price -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Discount Price</label>
                            <input value="{{ $edit_product->dis_price }}" type="number" name="discount_price" class="custom-input" placeholder="0.00">
                        </div>

                        <!-- Status -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="custom-select">
                                <option {{ $edit_product->status == 1 ? 'selected' : ''}} value="1">Active</option>
                                <option {{ $edit_product->status == 0 ? 'selected' : ''}} value="0">Inactive</option>
                            </select>

                        </div>

                        <!-- In Stock -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">In Stock</label>
                            <select name="in_stock" class="custom-select">
                                <option {{ $edit_product->is_stock == 1 ? 'selected' : ''}} value="1">In stock</option>
                                <option {{ $edit_product->is_stock == 0 ? 'selected' : ''}} value="0">Out of stock</option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Description</label>

                            <!-- RichTextEditor container -->
                            <div id="descriptions">
                                {{ $edit_product->description }}
                            </div>

                            <!-- Hidden textarea for form submission -->
                            <textarea hidden name="description" id="allData"></textarea>
                        </div>

                    </div>

                    <!-- Submit -->
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-success btn-lg px-4">
                            <span class="up-btn"><iconify-icon icon="mdi:uploads" width="24"
                                    height="24"></iconify-icon>
                                Upload</span>
                        </button>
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
    <!-- Rich Editor -->
    <script src="{{ asset('build/assets/JS/rte.js') }}"></script>
    <script src="{{ asset('build/assets/JS/all_plugins.js') }}"></script>
    <script>
        var editor1 = new RichTextEditor("#descriptions");

        $('form').on('submit', function() {
            $('#allData').val(editor1.getHTMLCode());
        });
    </script>
@endpush
