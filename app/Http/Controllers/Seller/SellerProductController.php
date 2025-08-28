<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Store;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SellerProductController extends Controller
{
    public function index()
    {
        $authuserid = Auth::id();
        $stores = Store::where('user_id', $authuserid)->get();
        return view('seller.product.create', compact('stores'));
    }

    public function manage()
    {
        $currentseller = Auth::id();
        $products = Product::where('seller_id', $currentseller)->with('store')->get();
        return view('seller.product.manage', compact('products'));
    }

    public function storeproduct(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'regular_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'sku' => 'required|string|max:100',
            'store_id' => 'required|exists:stores,id',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'stock_quantity' => 'required|integer|min:0',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'discounted_price' => 'nullable|numeric|min:0',
        ]);

        $product = Product::create([
            'product_name' => $request->product_name,
            'description' => $request->description,
            'sku' => $request->sku,
            'seller_id' => Auth::id(),
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'store_id' => $request->store_id,
            'regular_price' => $request->regular_price,
            'discounted_price' => $request->discounted_price,
            'tax_rate' => $request->tax_rate,
            'stock_quantity' => $request->stock_quantity,
            'slug' => $request->slug,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('product_images', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'img_path' => $path,
                    'is_primary' => false
                ]);
            }
        }

        return redirect()->back()->with('message', 'Product created successfully!');
    }

    public function edit($id)
    {
        $product = Product::where('id', $id)
            ->where('seller_id', Auth::id())
            ->with('images')
            ->firstOrFail();

        $stores = Store::where('user_id', Auth::id())->get();
        $categories = Category::all();
        $subcategories = Subcategory::where('category_id', $product->category_id)->get();

        return view('seller.product.edit', compact('product', 'stores', 'categories', 'subcategories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::where('id', $id)
            ->where('seller_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'product_name' => 'required|string|max:255',
            'regular_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'sku' => 'required|string|max:100',
            'store_id' => 'required|exists:stores,id',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'stock_quantity' => 'required|integer|min:0',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'discounted_price' => 'nullable|numeric|min:0',
            'slug' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
        ]);

        $product->update($request->only([
            'product_name',
            'description',
            'sku',
            'category_id',
            'subcategory_id',
            'store_id',
            'regular_price',
            'discounted_price',
            'tax_rate',
            'stock_quantity',
            'slug',
            'meta_title',
            'meta_description'
        ]));

        return redirect()->route('vendor.product.manage')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::where('id', $id)
            ->where('seller_id', Auth::id())
            ->firstOrFail();

        foreach ($product->images as $image) {
            if (Storage::disk('public')->exists($image->img_path)) {
                Storage::disk('public')->delete($image->img_path);
            }
            $image->delete();
        }

        $product->delete();

        return redirect()->route('vendor.product.manage')->with('success', 'Product deleted successfully!');
    }
}
