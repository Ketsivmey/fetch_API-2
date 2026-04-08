<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
    public function jsonResponse($status,$message,$product=null){
        return response()->json([
            'status' => $status,
            'message' => $message,
            'product'=>$product
        ]);
    }
    public function getAllproduct(){
        $product=Product::query()->orderBy('id','DESC')->get();
        return $this->jsonResponse(200,'Get product success.',$product);
    }

    public function Searchproduct($name)
{
        $result = Product::whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($name) . '%'])->get();

        if ($result->count() > 0) {
            return $this->jsonResponse(200, "Search Product Success", $result);
        } else {
            return $this->jsonResponse(404, "Product Not Found", []);
        }

}

 public function Detailproduct($id) {
    $product = Product::find($id); // ស្វែងរក product តាម id

    if (!$product) {
        return response()->json(['message' => 'Product not found'], 404);
    }

    return response()->json($product); // បោះទិន្នន័យចេញមកជា JSON
}
 public function Addproduct(Request $request)
{
    $input = $request->validate([
        'name' => 'required',
        'price' => 'required',
        'qty' => 'required',
        'size' => 'required',
    ]);

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename =$file->getClientOriginalName();
        $file->move('upload', $filename);
        $input['image'] = url('upload/' . $filename);
    }

    $input['isInstock'] = ($input['qty'] > 0) ? 1 : 0;

    $insert = Product::create($input);

    if ($insert) {
        return $this->jsonResponse(201, 'Create product success', $insert);
    } else {
        return $this->jsonResponse(500, 'Failed to create product');
    }
}
  public function updateProduct(Request $request,$id){
          $input = $request->validate([
        'name' => 'required',
        'price' => 'required',
        'qty' => 'required',
        'size' => 'required',
    ]);

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename =$file->getClientOriginalName();
        $file->move('upload', $filename);
        $input['image'] = url('upload/' . $filename);
    }
    $update=Product::query()->where('id',$id)->update($input);
    if($update){
        return $this->jsonResponse(200,'Update success',$update);
    }else{
        return $this->jsonResponse(404,'Product NOt Fount');
    }
  }
  public function deleteProduct($id){
    $delete=Product::query()->where('id',$id)->delete();
    if($delete){
        return $this->jsonResponse(200,'Delete success',$delete);
    }else{
        return $this->jsonResponse(404,'Product NOt Fount');
    }
  }

}
