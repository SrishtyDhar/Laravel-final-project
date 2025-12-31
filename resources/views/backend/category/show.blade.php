@extends('backend.layout')
@section('backend_content')
@push('backend_css')
    <style>
        .edit-btn{
            display: inline-flex;
            line-height: 0;
            align-items: center;
        }
        .delete-btn{
            display: inline-flex;
            line-height: 0;
            align-items: center;
        }
        .tab{
           line-height: 5;
            align-items: center; 
        }
    </style>
@endpush

    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Categories</h3>
            <a href="{{ route('dashboard.category.index') }}" class="btn btn-primary">Add New Category +</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive p-4 m-3">
                    <table class="table table-bordered table-striped mb-0 text-center">
                        <thead class="table">
                            <tr class="text-center">
                                <th>#</th>
                                <th>Title</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Meta Title</th>
                                <th>Meta Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        @forelse ($categories as $key=>$category)
                            <tr>
                                <td  class="text-center tab">{{ ++$key }}</td>
                                <td class="tab">{{ $category->title }}</td>
                                <td class="tab">
                                    @if ($category->image)
                                       <img style="width: 80px" src="{{ $category->image ? asset('storage/catrgory/'.$category->image): '' }}" alt="">
                                    @else
                                        <p class="text-danger">Not found!</p>
                                    @endif
                                </td>
                                <td class="tab">
                                    @if ($category->status == 1)
                                        <span class="badge text-bg-success">Active</span>
                                     @else
                                        <span class="badge text-bg-danger">Inactive</span>                                      
                                    @endif
                                </td>
                                <td class="tab">{{ $category->meta_title ? $category->meta_title: '---' }}</td>
                                <td class="tab">{{ $category->meta_description ? $category->meta_description: '---' }}</td>
                                <td class="tab">
                                    <a href="{{ route('dashboard.category.edit', $category->id) }}" class="btn btn-outline-primary edit-btn"><iconify-icon icon="material-symbols:edit-outline-sharp" width="24" height="24"></iconify-icon></a>

                                    <a href="{{ route('dashboard.category.delete', $category->id) }}" class="btn btn-outline-danger delete-btn"><iconify-icon icon="material-symbols:delete-outline" width="24" height="24"></iconify-icon></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="w-100 text-center">
                                    <span class="alert alert-danger d-block mt-3">No category found!</span>
                                </td>
                            </tr>
                        @endforelse
                    </table>
                    <div class="mt-5">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@push('backend_js')
    <script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>
@endpush