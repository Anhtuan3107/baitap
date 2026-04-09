<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // ======================
    // DASHBOARD
    // ======================
    public function dashboard()
    {
        $totalProduct = Product::count();
        $totalCategory = Category::count();

        // load luôn category để tránh lỗi khi hiển thị
        $newProducts = Product::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProduct',
            'totalCategory',
            'newProducts'
        ));
    }

    // ======================
    // DANH SÁCH
    // ======================
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->search($request->keyword)
            ->sortPrice($request->sort)
            ->paginate(5)
            ->withQueryString(); // giữ search khi phân trang

        return view('products.index', compact('products'));
    }

    // ======================
    // FORM THÊM
    // ======================
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // ======================
    // LƯU DỮ LIỆU
    // ======================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only([
            'name',
            'price',
            'quantity',
            'category_id'
        ]);

        // Upload ảnh
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('products', 'public');
        }

        Product::create($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Thêm sản phẩm thành công');
    }

    // ======================
    // FORM SỬA
    // ======================
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    // ======================
    // CẬP NHẬT
    // ======================
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only([
            'name',
            'price',
            'quantity',
            'category_id'
        ]);

        // Nếu có ảnh mới → xóa ảnh cũ
        if ($request->hasFile('image')) {

            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Cập nhật thành công');
    }

    // ======================
    // XÓA
    // ======================
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Xóa ảnh nếu có
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->back()
            ->with('success', 'Xóa thành công');
    }

    // ======================
    // CHI TIẾT (OPTIONAL)
    // ======================
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('products.show', compact('product'));
    }
}