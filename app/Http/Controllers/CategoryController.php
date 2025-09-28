<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use function Illuminate\Validation\validate;
use function Laravel\Prompts\form;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.category.index', ['categories' => Category::all()]);
    }
    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|regex:/[a-zA-Z]/|max:255|unique:categories,name',
            'description' => 'string',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:5048',
            'status' => 'required|in:0,1'
        ]);
        Category::newCategory($request);

        return redirect()->back()->with('message', 'Category created successfully.')->withInput([]);
    }

    public function edit($id)
    {
        return response()
            ->view('admin.category.edit', ['category' => Category::find($id)])
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');

    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|regex:/[a-zA-Z]/|max:255',
            'description' => 'required|string',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:10048',
            'status' => 'required|in:0,1'
        ]);
        $category = Category::find($request->id);
        if ($request->session()->has('category_updated_' . $category->id)) {
            return redirect('/category/index')->with('message', 'You have already updated this category.');
        }
        Category::updateCategory($request);
        $request->session()->put('category_updated_' . $category->id, true);

        return redirect('/category/index')->with('message', 'Category info updated successfully');
    }

    public function delete($id)
    {
        Category::deleteCategory($id);
        return back()->with('message', 'Category info Deleted');
    }
}
