<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DefaultAttribute;
use Illuminate\Http\Request;

class ProductAttributeController extends Controller
{
    public function index()
    {

        return view('admin.product_attribute.create');
    }

    public function manage()
    {
        $allattributes = DefaultAttribute::all();
        return view('admin.product_attribute.manage', compact('allattributes'));
    }

    public function createattribute(Request $request)
    {
        $request->validate([
            'attribute_name' => 'unique:default_attributes|max:100|min:1',
        ]);

        // Assuming you have a DefaultAttribute model
        DefaultAttribute::create([
            'attribute_name' => $request->attribute_name,
        ]);

        return redirect()->back()->with('success', 'DefaultAttribute created successfully.');
    }

    public function showattribute($id)
    {
        $attri_info = DefaultAttribute::find($id);
        return view('admin.product_attribute.edit', compact('attri_info'));
    }

    public function updateattribute(Request $request, $id)
    {
        $attri = DefaultAttribute::findOrFail($id);
        $validate_data = $request->validate([
            'attribute_name' => 'unique:default_attributes|max:100|min:5',
        ]);
        $attri->attribute_name = $request->attribute_name;
        $attri->save();

        return redirect()->route('productattribute.manage')->with('message', 'Attribute updated successfully');
    }

    public function deleteattribute($id)
    {
        $attri_info = DefaultAttribute::findOrFail($id);
        $attri_info->delete();

        return redirect()->route('productattribute.manage')->with('message', 'Attribute deleted successfully');
    }
}
