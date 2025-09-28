<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use function Carbon\this;

class SubCategoryController extends Controller
{
    public $categories, $subCategory;
    public function index()
    {
        return view('admin.subCategory.index', ['subCategories' => SubCategory::all()]);
    }
    public function create()
    {
        $this->categories = Category::all();
        return view('admin.subCategory.create', ['categories' => $this->categories]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required|unique:sub_categories,name'
        ]);
        SubCategory::newSubCategory($request);
        return back()->with('message' ,'Sub Category created successfully');
    }

    public function edit($id)
    {
        $this->categories = Category::all();
        $this->subCategory = SubCategory::find($id);

        return view('admin.subCategory.edit', [
            'categories' => $this->categories,
            'sub_category' => $this->subCategory
        ]);
    }
    public function update(Request $request)
    {
        SubCategory::updateSubCategory($request);
        return redirect('/sub-category/index')->with('message', 'updated successfully');
    }

    public function delete($id)
    {
        SubCategory::deleteSubCategory($id);
        return redirect('/sub-category/index')->with('message', 'updated successfully');
    }
}
