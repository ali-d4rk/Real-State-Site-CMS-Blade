<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Models\PropertyCategory;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = PropertyCategory::get();

        return view('dashboard.property.category.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.property.category.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:property_categories,name',
        ]);

        PropertyCategory::create([
            'name' => $validated['name'],
        ]);

        return redirect()->route('categories.index')->with('success','Category Add Successfully !!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = PropertyCategory::find($id);

        return view('dashboard.property.category.update',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:property_categories,name,',
        ]);

        PropertyCategory::updateOrCreate(
            ['id' => $id],
            ['name' => $validated['name']]
        );

        return redirect()->back()->with('success','Category Updated Successfully !!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        PropertyCategory::find($id)->delete();
        return redirect()->back()->with('success','Category Deleted Successfully !!');
    }
}
