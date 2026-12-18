<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['namespace' => 'App\Http\Livewire\Auth'], function(){

    // Login
    Route::get('/login', \Login::class)->name('login');

});


Route::group(['namespace' => 'App\Http\Livewire\Main'], function () {

    // Halaman Utama
    Route::get('/{id}', \Main\Index::class);
    Route::get('/main/menu/{type}', \Menu\Menu::class);
    Route::get('/main/kategori', \Kategori\Kategori::class);
});