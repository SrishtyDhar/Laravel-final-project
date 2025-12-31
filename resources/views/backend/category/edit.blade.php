@extends('backend.layout')
@push('backend_css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Card Styling (same as screenshot) */
        .profile-card {
            background: #ffffff;
            border-radius: 14px;
            border: none;
            padding: 20px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }

        /* Labels */
        .custom-label {
            font-weight: 600;
            color: #444;
            font-size: 14px;
        }

        /* Inputs / Select / Textarea */
        .form-input {
            background: #F7F9FC;
            border: none;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            transition: 0.2s ease-in-out;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .form-input:focus {
            background: #fff;
            border: 1px solid #1A73E8;
            box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.15);
        }

        /* Button */
        .save-btn {
            padding: 10px 28px;
            font-weight: 600;
            background: #1A73E8;
            border-radius: 10px;
            border: none;
        }

        .save-btn:hover {
            background: #155ec2;
        }

        /* select2 */
        .select2-container {
            height: 42px;
        }

        .select2-container--default .select2-selection--single {
            background: #F7F9FC;
            border: none;
            border-radius: 10px;
            padding: 7px 14px;
            font-size: 14px;
            transition: 0.2s ease-in-out;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.08);
            height: 100%;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 8px;
        }
    </style>
@endpush
@section('backend_content')
    <div class="container-fluid mt-4">

        <div class="d-flex justify-content-between align-items-center mb-2">
            <h3 class="fw-bold">Category Edit</h3>
            <a href="{{ route('dashboard.category.show') }}"><button class="btn btn-primary">Show All Products</button></a>
        </div>
        <div class="container-fluid py-4">



            <div class="card profile-card">
                <div class="card-body">

                    <form action="{{ route('dashboard.category.update', $edit_category->id)  }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('put')

                        <div class="row g-4">

                            <!-- Title -->
                            <div class="col-md-4">
                                <label class="form-label custom-label">Category Title <span
                                        class="text-danger">*</span></label>
                                <input value="{{ $edit_category->title }}" type="text" name="title" class="form-control form-input"
                                    placeholder="Enter category title">
                                @error('title')
                                    <p class="text-danger mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label custom-label">Category selection</label>
                                <select class="js-example-basic-single form-control form-input" name="state">
                                    @foreach ($allCategory as $category)
                                        <option {{ $category->id == $edit_category->parent_id ? 'selected' : '' }} value="{{ $category->id}}">{{ $category->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Status -->
                            <div class="col-md-4">
                                <label class="form-label custom-label">Status<span class="text-danger">*</span></label>
                                <select name="status" class="form-select form-input">
                                    <option value="" selected disabled>--Select Items--</option>
                                    <option {{ $edit_category->status == 1 ? 'selected' : '' }} value="1">Active</option>
                                    <option {{ $edit_category->status == 0 ? 'selected' : '' }} value="0">Inactive</option>
                                </select>
                                @error('status')
                                    <p class="text-danger mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Image -->
                            <div class="col-md-4">
                                <label class="form-label custom-label">Category Image</label>
                                <input type="file" name="image" class="form-control form-input" accept="image/*">
                                <img width="80px" src="{{ $edit_category->image ? asset('storage/catrgory/'. $edit_category->image): asset('placeholder-image.png') }}" alt="">
                                
                            </div>

                            <!-- Meta Title -->
                            <div class="col-md-6">
                                <label class="form-label custom-label">Meta Title</label>
                                <input value="{{ $edit_category->meta_title }}" type="text" name="meta_title" class="form-control form-input"
                                    placeholder="Meta title for SEO">
                            </div>

                            <!-- Meta Description -->
                            <div class="col-md-12">
                                <label class="form-label custom-label">Meta Description</label>
                                <textarea class="form-control form-input" rows="5" placeholder="Meta description for SEO">{{ $edit_category->meta_description }}</textarea>
                            </div>

                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary save-btn">Save Category</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>



    </div>
@endsection

@push('backend_js')
    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });
    </script>
@endpush
