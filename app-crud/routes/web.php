<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

use function Pest\Laravel\put;

Route::get('/', function () {
    return view('welcome');
});


Route::get("/products", [ProductController::class, 'index'])->name('Products.index');
Route::get("/products/create", [ProductController::class, 'create'])->name("Products.create");
Route::post("/products", [ProductController::class, 'store'])->name("Products.store");
Route::get("/products/{product}/edit", [ProductController::class, 'edit'])->name("Products.edit");
Route::put("/products/{product}/update", [ProductController::class, 'update'])->name("Products.update");
Route::put("/products/{product}/destroy", [ProductController::class, 'destroy'])->name("Products.destroy");





