<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
Route::group([ 'namespace' => 'App\Http\Controllers\Front', 'middleware' => ['limitReq']], function (){
        
    Route::get('/', 'HomeController@home');
    Route::get('/home', 'HomeController@home')->name('front/home');
    Route::get('/privacy-policy', 'HomeController@privacy')->name('front/privacy-policy');
});
