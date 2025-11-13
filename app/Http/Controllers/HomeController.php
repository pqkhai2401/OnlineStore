<?php
namespace App\Http\Controllers;


use Illuminate\Http\Request;

class HomeController extends Controller{
    public function index(){
        $viewData=[];
        $viewData["title"]="Trang chủ  - Online Store";
        return view('home.index')->with("viewData",$viewData);
    }
    public function about(){
        $title="Giới thiệu - Online Store";
        $subtitle="Giới thiệu";
        $description="Đây là trang about giới thiệu!";
        $author="Phát triển bởi: Mr.Khải";
        return view("home.about")
        ->with("title",$title)
        ->with("subtitle",$subtitle)
        ->with("description",$description)
        ->with("author",$author);
    }

}