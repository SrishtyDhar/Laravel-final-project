<?php

namespace App\Http\Controllers\Backend\Product;

use App\Models\Image\Image;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use SweetAlert2\Laravel\Swal;
use App\Models\Product\Product;
use App\Models\Category\Category;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    //Product_Index
    public function productIndex()
    {
        $categories = Category::get();
        return view('backend.product.index', compact('categories'));
    }

    //Product_Create
    public function productCreate(Request $request)
    {

        $product = new Product();
        $product->title = $request->title;
        $product->category_id = $request->state;
        $product->slug = 'product' . time() . Str::slug($request->title);
        $product->price = $request->price;
        $product->dis_price = $request->discount_price;
        $product->is_stock = $request->in_stock;
        $product->status = $request->status;
        $product->description = $request->description;
        $product->save();
        Swal::success([
            'title' => 'Category Updated',
        ]);
        return back();
    }

    // Product_Show
    public function productShow()
    {
        $products = Product::simplePaginate(6);
        return view('backend.product.show', compact('products'));
    }

    // Product_Edit
    public function productEdit($id)
    {
        $categories = Category::get();
        $edit_product = Product::find($id);
        return view('backend.product.edit', compact('edit_product', 'categories'));
    }

    // Product_Update
    public function productUpdate(Request $request, $id)
    {
        $product = Product::find($id);
        $product->title = $request->title;
        $product->category_id = $request->state;
        $product->slug = 'product' . time() . Str::slug($request->title);
        $product->price = $request->price;
        $product->dis_price = $request->discount_price;
        $product->is_stock = $request->in_stock;
        $product->status = $request->status;
        $product->description = $request->description;
        $product->save();
        Swal::success([
            'title' => 'Product Updated',
        ]);
        return redirect()->route('dashboard.product.show');
    }

    // Product_Delete
    public function productDelete($id)
    {
        Product::find($id)->delete();
        return redirect()->route('dashboard.product.show');
    }

    // Product_Image
    public function productImage()
    {
        $products = Product::select('id', 'title')->get();
        return view('backend.product.image', compact('products'));
    }

    // Product_Images_Store
    public function productImagesStore(Request $request)
    {

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $uniName = 'product-' . time() . '.' . $image->getClientOriginalName();
                $image->storeAs('product/', $uniName, 'public');
                Image::create([
                    'image' => $uniName,
                    'product_id' => $request->product_id,

                ]);
            }
        };
        Swal::success([
            'title' => 'Product image Updated',
        ]);
        return redirect()->route('dashboard.product.image.show');

    }

    // Product_Image_Show
    public function productImageShow()
    {
        $images = Product::with('images')->get();
        return view('backend.product.imageShow', compact('images'));
    }

    // Product_Image_Edit
    public function productImageEdit($id)
    {
        $products = Product::select('id', 'title')->get();
        $findImages = Product::with('images')->find($id);
        return view('backend.product.editImage', compact('products', 'findImages'));
    }
    // Product_Image_Delete
    public function productImageDelete($id)
    {
        Image::find($id)->delete();
        return back();
    }
    // Product_Image_Update
    public function productImageUpdate(Request $request, $id)
    {

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $uniName = 'product-' . time() . '.' . $image->getClientOriginalName();
                $image->storeAs('product/', $uniName, 'public');
                Image::create([
                    'image' => $uniName,
                    'product_id' => $request->product_id,

                ]);
            }
        };
        Swal::success([
            'title' => 'Product image Updated',
        ]);
        return redirect()->route('dashboard.product.image.show');
    }
}
