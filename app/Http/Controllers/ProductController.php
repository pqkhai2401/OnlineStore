<?php

namespace App\Http\Controllers;
use App\Models\Product;

use Illuminate\Http\Request;

class ProductController extends Controller{
    //Không cần dữ liệu giả nữa vì đã có dữ liệu từ database

    // public static $products=[
    //     ["id"=>"1","name"=>"TV","description"=>"Best TV","image"=>"TV.jpg","price"=>"2000"],
    //     ["id"=>"2","name"=>"iPhone","description"=>"Best iPhone","image"=>"iPhone.jpg","price"=>"1500"],
    //     ["id"=>"3","name"=>"ChromeCast","description"=>"Best ChromeCast","image"=>"ChromeCast.jpg","price"=>"300"],
    //     ["id"=>"4","name"=>"Glasses","description"=>"Best Glasses","image"=>"Glasses.jpg","price"=>"500"]
    // ];
    public function index(){
        $viewData=[];
        $viewData["title"]="Products - Online Store";
        $viewData["subtitle"]="Danh sách sản phẩm.";
        // $viewData["products"]=ProductController::$products;
        $viewData["products"]=Product::all();
        return view('product.index')->with("viewData",$viewData);
    }
    public function show($id){
        $viewData=[];
        $product=Product::findOrFail($id);//nếu id không có trong db thì hiển thị trang lỗi 404
        // $product=ProductController::$products[$id-1];
        $viewData["title"]=$product->getName()." - Online Store";
        $viewData["subtitle"]=$product->getName()." - Thông tin sản phẩm";
        $viewData["product"]=$product;
        return view('product.show')->with("viewData",$viewData);
    }
}