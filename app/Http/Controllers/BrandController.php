<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
        public function index()
    {
        $brands = Brand::all();

        return view('brands.index', compact('brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand_name' => 'required|unique:brands,brand_name'
        ]);

        Brand::create([
            'brand_name' => $request->brand_name
        ]);

        return redirect('/brands')->with('success', 'Brand added successfully');
    }

    public function destroy($id)
    {
        Brand::destroy($id);

        return redirect('/brands')->with('success', 'Brand deleted successfully');
    }
}
