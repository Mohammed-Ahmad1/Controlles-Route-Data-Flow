<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\FeedbackController;
use Illuminate\Support\Facades\Route;
use App\Http\controllers\PageController;
use App\Http\controllers\ProductController;
use App\Http\Controllers\AdminController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route ::get('/',[PageController::class,'home']);
Route :: get ('/about',[PageController::class,'about']);
route ::get('/contact',[PageController::class,'contact']);

Route::get('/user/{name}', [PageController::class,'user']);

route::get ('/product',[PageController::class,'product']);
Route::get('/product/{name}', [PageController::class, 'productDetails']);

Route::resource('products',ProductController::class);
//*****************************************************************************
Route::prefix('admin')->group(function () {
Route::get('/dashboard', [AdminController::class,'dashboard'])->name('admin.dashboard');
});
//*****************************************************************************
Route::get('/contactcsrf', [ContactController::class,'create'])->name('contact.create');
Route::post('/contact', [ContactController::class,'store'])->name('contact.store');

// Route::get('/contact/result', function () {return "Message sent successfully";})->name('contact.result');
//*****************************************************************************
Route::resource('feedback', FeedbackController::class);