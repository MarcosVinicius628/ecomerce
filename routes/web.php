<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'App\Http\Controllers\WebsiteController@home');


Route::get('/contato', function () {
    return view('contato');
});

Route::get('/index', function () {
    return view('home');
});

Route::get('/carrinho', function () {
    return view('carrinho');
});

Route::get('catalogo', function() {
    return view('catalogo');
});

Route::get('checkout', function() {
    return view('checkout');
});

Route::get('produto', function(){
    return view('produto');
});


Route::prefix('/admin')->group(function(){

Route::get('/admin', function (){
    return view('admin.home');
});

Route::get('/admin/clientes', function (){
    return view('admin.clientes');
});

Route::get('/admin/produtos', function (){
    return view('admin.produtos');
});

Route::get('/admin/configuracoes', function (){
    return view('admin.configuracoes');
});

Route::get('/admin/pedidos', function (){
    return view('admin.pedidos');
});
});