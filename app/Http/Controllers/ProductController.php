<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function viewProduct(){
        $products = Product::orderBy('id','ASC')->paginate(5);
        return view('page.view_product', compact('products'));
    }

    public function showForm(){
        return view('page.add_product');
    }

    public function addProduct(Request $request){
        $data = $request->validate([
            'name'        => 'required',
            'price'       => 'required|numeric',
            'qty'         => 'required|integer',
            'status'      => 'required',
            'description' => 'required',
        ]);

        if($request->hasFile('image')){
            $file = $request->file('image');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('upload'), $fileName);
            $data['image'] = 'upload/'.$fileName;
        } else {
            $data['image'] = $request->old_image ?? null;
        }

        Product::create($data);
        return redirect()->route('showForm')->with('success','Add Product Success');
    }

    public function destroy($id){
        Product::findOrFail($id)->delete();
        return redirect()->route('view')->with('success','Product deleted successfully!');
    }

    //  Edit form
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('page.edit_product', compact('product'));
    }

    //  Update product
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name'        => 'required',
            'price'       => 'required|numeric',
            'qty'         => 'required|integer',
            'status'      => 'required',
            'description' => 'required',
        ]);

        $product = Product::findOrFail($id);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('upload'), $fileName);

            // optional: delete old image if exists
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            $data['image'] = 'upload/'.$fileName;
        } else {
            // ប្រសិនបើមិន upload ថ្មី → ប្រើរូបចាស់
            $data['image'] = $product->image;
        }

        $product->update($data);

        return redirect()->route('view')->with('success','Product updated successfully!');
    }


}
