<?php

use Illuminate\Support\Facades\Route;


route::get('/','App\Http\Controllers\HomeController@index')->name('home.index');
route::get('/about','App\Http\Controllers\HomeController@about')->name('home.about');
route::get("/products",'App\Http\Controllers\ProductController@index')->name('product.index');
route::get("/products/{id}",'App\Http\Controllers\ProductController@show')->name('product.show');