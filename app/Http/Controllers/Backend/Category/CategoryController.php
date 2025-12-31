<?php

namespace App\Http\Controllers\Backend\Category;

use Illuminate\Http\Request;
use SweetAlert2\Laravel\Swal;
use App\Models\Category\Category;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    // CategoryIndex
    public function categoryIndex()
    {
        $allCategory = Category::select('id', 'title')->get();
        return view('backend.category.index', compact('allCategory'));
    }

    // CategoryStore
    public function categoryStore(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'status' => 'required',
        ]);

        $category = new Category();
        $category->title = $request->title;
        $category->parent_id = $request->state;
        $category->status = $request->status;
        $category->meta_title = $request->meta_title;
        $category->meta_description = $request->meta_description;

        if ($request->hasFile('image')) {
            $meta_image = $request->file('image');
            $uniName = 'category-' . time() . '.' . $meta_image->getClientOriginalName();
            $meta_image->storeAs('catrgory/', $uniName, 'public');
            $category->image = $uniName;
        }

        $category->save();
        Swal::success([
            'title' => 'New Category Updated',
        ]);
        return back();
    }

    // CategoryShow
    public function categoryShow()
    {
        $categories = Category::with('subcategory')->latest()->simplePaginate(4);
        return view('backend.category.show', compact('categories'));
    }

    // CategoryEdit
    public function categoryEdit($id)
    {
        $edit_category = Category::find($id);
        $allCategory = Category::select('id', 'title')->get();
        return view('backend.category.edit', compact('edit_category', 'allCategory'));
    }

    // CategoryUpdate
    public function categoryUpdate(Request $request, $id)
    {

        $request->validate([
            'title' => 'required',
            'status' => 'required',
        ]);
        $update_category = Category::find($id);
        $update_category->title = $request->title;
        $update_category->parent_id = $request->state;
        $update_category->status = $request->status;
        $update_category->meta_title = $request->meta_title;
        $update_category->meta_description = $request->meta_description;

        if ($request->hasFile('image')) {
            $meta_image = $request->file('image');
            $uniName = 'category-' . time() . '.' . $meta_image->getClientOriginalName();
            $meta_image->storeAs('catrgory/', $uniName, 'public');
            $update_category->image = $uniName;
        }

        $update_category->save();
        Swal::success([
            'title' => 'Category Updated',
        ]);
        return redirect()->route('dashboard.category.show');
    }

    // CategoryDelete
    public function categoryDelete($id)
    {
        Category::find($id)->delete();
        return back();
    }
}
