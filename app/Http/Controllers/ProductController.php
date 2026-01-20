<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function ProductManagement()
    {
        try {
            $data = Product::where('isActive', 1)
                ->orderBy('created_at', 'asc')
                ->get();

            return view('admin.products.productManagement', compact('data'));

        } catch (Exception $e) {
            return redirect()->back()->withErrors('Something Went Wrong');
        }
    }

    public function AddProduct(Request $request)
    {
        try {
            $productId = Str::random(7);

            if (DB::table('products')->where('productId', $productId)->exists()) {
                $productId = Str::random(7);
            }

            if (DB::table('products')
                ->where('product_name', $request->product_name)
                ->where('isActive', 1)
                ->exists()) {

                return redirect()->back()->withErrors(['Product Already Exists']);
            }

            Product::create([
                'productId' => $productId,
                'product_name' => $request->product_name,
                'quantity' => $request->quantity ?? 0,
                'price' => $request->price,
                'isActive' => 1,
            ]);

            return redirect()->back()->with('message', 'Product Added Successfully');

        } catch (Exception $e) {
            return redirect()->back()->withErrors('Something Went Wrong');
        }
    }

    public function EditProduct(Request $request)
    {
        try {
            if (DB::table('products')
                ->where('product_name', $request->product_name)
                ->where('isActive', 1)
                ->whereNotIn('id', [$request->id])
                ->exists()) {

                return redirect()->back()->withErrors(['Product Already Exists']);
            }

            DB::table('products')->where('id', $request->id)->update([
                'product_name' => $request->product_name,
                'quantity' => $request->quantity,
                'price' => $request->price,
            ]);

            return redirect()->back()->with('message', 'Product Edited Successfully');

        } catch (Exception $e) {
            return redirect()->back()->withErrors('Something Went Wrong');
        }
    }

    public function ProductDelete(Request $request)
    {
        try {
            DB::table('products')->where('id', $request->id)->update([
                'isActive' => 0,
            ]);

            return redirect()->back()->with('message', 'Product Deleted Successfully');

        } catch (Exception $e) {
            return redirect()->back()->withErrors('Something Went Wrong');
        }
    }
}


