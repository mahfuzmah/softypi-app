<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.brand.index', ['brands' => Brand::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.brand.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|regex:/[a-zA-Z]/|max:255|unique:categories,name',
            'description' => 'string',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:10048',
            'status' => 'required|in:0,1'
        ]);
        Brand::newBrand($request);

        return redirect()->back()->with('message', 'Category created successfully.')->withInput([]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Brand $brand)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return response()
            ->view('admin.brand.edit', ['brand' => Brand::find($id)])
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|regex:/[a-zA-Z]/|max:255',
            'description' => 'string',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:10048',
            'status' => 'required|in:0,1'
        ]);
        $brand = Brand::find($request->id);
        if ($request->session()->has('brand_updated_' . $brand->id)) {
            return redirect('/brand/index')->with('message', 'You have already updated this brand.');
        }
        Brand::updateBrand($request);
        $request->session()->put('brand_updated_' . $brand->id, true);

        return redirect('/brand/index')->with('message', 'Brand info updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        Brand::deleteBrand($id);
        return back()->with('message', 'Category info Deleted');
    }
}
