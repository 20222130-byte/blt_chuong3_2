<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if($request->search){
            $query->where('name','like','%'.$request->search.'%');
        }

        if($request->sort == 'asc'){
            $query->orderBy('price','asc');
        } elseif($request->sort == 'desc'){
            $query->orderBy('price','desc');
        }

        $products = $query->paginate(5);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->all();

        // ✅ upload ảnh
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success','Thêm thành công');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->all();

        // ✅ nếu có ảnh mới → lưu
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        } else {
            // ✅ không upload thì giữ ảnh cũ
            $data['image'] = $product->image;
        }

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success','Cập nhật thành công');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success','Xóa thành công');
    }
}