<?php

namespace App\Http\Controllers;

use App\Models\Products;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    //

    public function list_products()
    {
           // echo "list products";

            $products = Products::all();

             return view('list_products', compact('products'));
    }

    public function save_products(Request $request)
    {
       $request->validate([
        'name' => 'required|string',
       'images'   => 'required|array',
    'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $product = new Products();
    $product->product_name = $request->name;

    $product->product_price = $request->price;

    $product->product_desccription = $request->description;

     if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $filename = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/products'), $filename);

            // Save each image (example: JSON or separate table)
            // Option 1: store as JSON
            $images[] = $filename;
        }

        $product->product_image = json_encode($images);
       // $product->save();
    }

    $product->save();

    return response()->json(['message' => 'Product added successfully!']);
    }

    public function update_products(Request $request)
    {
       $request->validate([
        'name' => 'required|string',
       'images'   => 'required|array',
    'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $product2 = new Products();
    $product2->product_name = $request->name;

     $id = $request->id;

    $product2->product_price = $request->price;

    $product2->product_desccription = $request->description;

    /*if ($request->hasFile('image')) {
        $path = $request->file('image')->store('products', 'public');
        $product2->product_image = $path;
    }
        */

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $filename = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/products'), $filename);

            // Save each image (example: JSON or separate table)
            // Option 1: store as JSON
            $images[] = $filename;
        }

        $product2->product_image = json_encode($images);
       // $product->save();
    }
$product3 = $product2->toArray();
            $product = Products::findOrFail($id);
        $product->update($product3);
    //$product->save();

    return response()->json(['message' => 'Product updated successfully!']);
    }

    public function add_products() {

     //   echo "add products";

         return view('add_products');

    }

    public function edit_products($id)
    {
      

         $products = Products::findOrFail($id);
    return view('edit_products', compact('products'));

         
    }

    public function delete_product($id)
    {
        
$product = Products::findOrFail($id);
    $product->delete();

    return redirect()->route('list_products');

        
    }

    public function destroy($id)
{
    Products::findOrFail($id)->delete();

    return redirect('/list_products')
        ->with('success', 'Product deleted successfully');
}

    public function view_products($id)
    {
       

           $products = Products::findOrFail($id);
    return view('view_products', compact('products'));

        
    }
}
