<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.unit.index', ['units' => Unit::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.unit.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|regex:/[a-zA-Z]/|max:255',
            'description' => 'string',
            'status' => 'required|in:0,1'
        ]);
        Unit::newUnit($request);

        return redirect()->back()->with('message', 'unit created successfully.')->withInput([]);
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
            ->view('admin.unit.edit', ['unit' => Unit::find($id)])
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
            'status' => 'required|in:0,1'
        ]);
        $unit = Unit::find($request->id);
        if ($request->session()->has('unit_updated_' . $unit->id)) {
            return redirect('/unit/index')->with('message', 'You have already updated this unit.');
        }
        Unit::updateUnit($request);
        $request->session()->put('unit_updated_' . $unit->id, true);

        return redirect('/unit/index')->with('message', 'Unit info updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        Unit::deleteUnit($id);
        return back()->with('message', 'Unit info Deleted');
    }
}
