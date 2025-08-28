<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class MasterCategoryController extends Controller
{
    public function storecat(Request $request)
    {
        $validate_data = $request->validate([
            'category_name' => 'unique:categories|max:100|min:5',
        ]);

        Category::create($validate_data);

        return redirect()->back()->with('message', 'Category created successfully');
    }

    public function showcat($id)
    {
        $category_info = Category::find($id);
        return view('admin.category.edit', compact('category_info'));
    }

    public function updatecat(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $validate_data = $request->validate([
            'category_name' => 'unique:categories|max:100|min:5',
        ]);
        $category->category_name = $request->category_name;
        $category->save();

        return redirect()->route('category.manage')->with('message', 'Category updated successfully');
    }

    public function deletecat($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('category.manage')->with('message', 'Category deleted successfully');
    }
}
