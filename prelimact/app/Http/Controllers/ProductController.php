<?php

namespace App\Http\Controllers;
use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
     public function getProductsById($id){
        $products = Products::find($id);
        return response()->json($products);
    }
    public function deleteProduct($id)
{
    $item = Products::findOrFail($id);
    $item->delete();

    return response()->json(['message' => 'Deleted successfully.']);
}

    public function getAllProducts(){
$products = Products::all();

return response()->json($products);
    }
    public function updateProduct(Request $request, $id)
{
    $validated = $request->validate([
        'name' => 'sometimes|string|',
        'description' => 'sometimes|string',
         'color' => 'sometimes|string',
         'price' => 'sometimes|numeric',
            'stock' => 'sometimes|integer',
    ]);

    $item = Products::findOrFail($id);
    $item->update($validated);

    return response()->json(['message' => 'Updated successfully.', 'data'=> $item]);
}
public function createProduct(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|',
        'description' => 'required|string',
         'color' => 'required|string',
         'price' => 'required|numeric',
         'stock' => 'required|integer',
    ]);

   $createdProduct =  Products::create($validated);

    return response()->json(['message' => 'Created successfully.',
     'data'=> $createdProduct
]);
} 
   
}
