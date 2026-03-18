<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data=product::all();
        return view('admin.dashboard', ['prod_arr'=>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.add_product');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $table=new product();
        $table->name=$request->name;
        $table->description=$request->description;
        $table->price=$request->price;
        
        if ($request->hasFile('image')) {

         $file = $request->file('image');
            $filename = time() . "_img." . $file->getClientOriginalExtension();
            $file->move(public_path('upload/product/'), $filename);

             $table->image = $filename;
        }
        $table->save();
            Alert::success('Success', 'Product added successfully!');
        return redirect('/dashboard');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data=product::find($id);
        return view('admin.edit_product', ['data'=>$data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, product $product, $id)
    {
        $data=product::find($id);
        $data->name=$request->name;
        $data->description=$request->description;
        $data->price=$request->price;
        if($request->hasFile('image')){
              $file = $request->file('image');
           $filename = time() . "_img." . $file->getClientOriginalExtension();
            $file->move(public_path('upload/product/'), $filename);

            $data->image = $filename;
        }
        $data->save();
            Alert::success('Success', 'Product updated successfully!');
        return redirect('/dashboard');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(product $product, $id)
    {
        $data = product::find($id);
        $data->delete();
            Alert::success('Success', 'Product deleted successfully!');
        return redirect('/dashboard');
    }
}
