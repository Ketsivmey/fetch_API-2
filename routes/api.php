<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::controller(UserController::class)->group(function(){
    Route::post('/auth/register','Register');
    Route::post('/auth/login','Login');

    Route::get('/users','Getuser');
    Route::put('/usrs/edituser/{id}','Editusers');
    Route::delete('/users/delete/{id}','Deleteusers');
    Route::get('/users/detail/{id}','Detailusers');
    Route::get('/users/search/{name}','Searchusers');
});
Route::middleware('auth:api')->group(function () {
    Route::controller(UserController::class)->group(function () {
        Route::post('/auth/logout', 'Logout');
    });
});
Route::middleware(['auth:api', 'role:1'])->group(function () {
   Route::controller(ProductController::class)->group(function(){
     Route::post('/products/addproduct','Addproduct');
     Route::put('/products/update-product/{id}','updateProduct');
     Route::delete('/products/delete-product/{id}','deleteProduct');
   });
});
Route::controller(ProductController::class)->group(function(){
     Route::get('/products','getAllproduct');
     Route::get('/product/searchproduct/{name}','Searchproduct');
     Route::get('/product/detail/{id}','Detailproduct');
});

