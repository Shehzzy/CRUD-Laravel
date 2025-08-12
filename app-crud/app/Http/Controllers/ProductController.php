<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    //

    public function index()
    {
        $products = Product::all();
        return view("Products.index", ["products" => $products]);
    }


    public function create()
    {
        return view("Products.create");
    }


    public function store(Request $request)
    {
        // dd($request);
        $data = $request->validate(
            [
                'name' => 'required',
                'qty' => 'required|integer',
                'price' => 'required|decimal:0,2',
                'description' => 'nullable'
            ]
        );
        $newProduct = Product::create($data);
        return redirect(route("Products.index"));
    }


    public function edit(Product $product)
    {


        return view("Products.edit", ['product' => $product]);
    }


    public function update(Product $product, Request $request)
    {

        $data = $request->validate(
            [
                'name' => 'required',
                'qty' => 'required|integer',
                'price' => 'required|decimal:0,2',
                'description' => 'nullable'
            ]
        );
        $product->update($data);
        return redirect(route("Products.index"))->with('success', "Product updated successfullly");
    }

    public function destroy(Product $product) {
        $product->delete();
        return redirect(route("Products.index"))->with('success', "Product deleted successfullly");

    }
}
