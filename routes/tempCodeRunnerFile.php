<?php
Route::get('/{name}/{id}', function ($name, $id=null) {
    $demo = "<i>CSE 2k21</i>";
    $data = compact('name', 'id', 'demo');
    return view('welcome')->with($data);
});