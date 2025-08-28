<?php

namespace App\Http\Controllers;

use App\Models\Subcategory;
use Illuminate\Http\Request;

class MasterSubcategoryController extends Controller
{
    public function storesubcat(Request $request)
    {
        $validate_data = $request->validate([
            'subcategory_name' => 'unique:subcategories|max:100|min:5',
            'category_id' => 'required|exists:categories,id'
        ]);

        Subcategory::create($validate_data);

        return redirect()->back()->with('message', 'Subcategory created successfully');
    }

    public function showsubcat($id)
    {
        $subcategory_info = Subcategory::find($id);
        return view('admin.sub_category.edit', compact('subcategory_info'));
    }

    public function updatesubcat(Request $request, $id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $validate_data = $request->validate([
            'subcategory_name' => 'unique:subcategories|max:100|min:5',
            // 'category_id' => 'required|exists:categories,id'
        ]);
        $subcategory->subcategory_name =  $request->subcategory_name;
        $subcategory->save();

        return redirect()->route('subcategory.manage')->with('message', 'Subcategory updated successfully');
    }

    public function deletesubcat($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $subcategory->delete();

        return redirect()->route('subcategory.manage')->with('message', 'Subcategory deleted successfully');
    }
}
