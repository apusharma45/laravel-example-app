<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/{name}/{id?}', function ($name, $id=null) {
    $demo = "<i>CSE 2k21</i>";
    $data = compact('name', 'id', 'demo');
    return view('welcome')->with($data);
});
