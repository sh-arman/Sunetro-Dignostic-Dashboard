<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $category = Category::latest()->get();
        return view('category.category', compact('category'));
    }

    public function store(Request $request)
    {
        $category = new Category();
        $category->category_name = $request->category_name;
        $category->description = $request->description;
        $category->status = $request->status;
        $category->created_at = Carbon::now();
        $category->save();
        toastr()->success(' New Category Created Successfully.');
        return Redirect()->back();
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        toastr()->error(' Category Deleted Successfully.');
        return Redirect()->back();
    }

    public function edit(Request $request)
    {
        $category_info = Category::find($request->value);
        return view('category.category_edit', compact('category_info'));
    }
    public function update(Request $request)
    {
        $category = Category::findOrFail($request->id);
        $category->category_name = $request->category_name;
        $category->description = $request->description;
        $category->status = $request->status;
        $category->updated_at = Carbon::now();
        $category->save();
        toastr()->success(' Category Updated Successfully.');
        return Redirect()->back();
    }
}
