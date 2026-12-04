<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Mobile;
use Illuminate\Http\Request;

class MobileController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->search;

        $mobiles = Mobile::with('brand')
            ->when($search, function ($query) use ($search) {
                $query->where('mobile_name', 'like', "%$search%");
            })
            ->when($request->brand_id, function ($query) use ($request) {
                $query->where('brand_id', $request->brand_id);
            })
            ->get();

        $brands = Brand::all();

        return view('mobiles.index', compact('mobiles', 'brands'));
    }

    public function create()
    {
        $brands = Brand::all();

        return view('mobiles.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'mobile_name' => 'required',
            'price' => 'required|numeric|min:1',
            'ram' => 'required',
            'storage' => 'required',
            'quantity' => 'required|integer|min:0'
        ]);

        Mobile::create($request->all());

        return redirect('/mobiles')->with('success', 'Mobile added successfully');
    }

    public function edit($id)
    {
        $mobile = Mobile::findOrFail($id);
        $brands = Brand::all();

        return view('mobiles.edit', compact('mobile', 'brands'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'mobile_name' => 'required',
            'price' => 'required|numeric|min:1',
            'ram' => 'required',
            'storage' => 'required',
            'quantity' => 'required|integer|min:0'
        ]);

        $mobile = Mobile::findOrFail($id);
        $mobile->update($request->all());

        return redirect('/mobiles')->with('success', 'Mobile updated successfully');
    }

    public function destroy($id)
    {
        Mobile::destroy($id);

        return redirect('/mobiles')->with('success', 'Mobile deleted successfully');
    }
}
