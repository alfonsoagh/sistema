<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hola', function () {
    return 'Hola Mundo';
});

Route::get('/saludo/{nombre?}', function ($nombre = 'Invitado') {
    return "Hola, $nombre";
});

Route::redirect('/here', '/there');


Route::get('/there', function () {
    return 'You have been redirected there.';
});

Route::group(['prefix' => 'admin'], function () {
    Route::get('/dashboard', function () {
        return 'Admin Dashboard';
    });

    Route::get('/users', function () {
        return 'Admin Users';
    });
});

Route::get('/db', function(){
    return env('DB_CONNECTION');
});

Route::get('/dd', function(){
    $nombre="Juan Carlos";
    dd($nombre);
    return env('DB_CONNECTION');
});

Route::get('/config', function(){
    return config('app.timezone');
});


//Route::view('/producto', 'producto');

Route::get('/producto', function () {
    //return view('almacen.producto', ['nombre'=>'Televisor', 'precio'=>2500, 'marca'=>'Samsung']);
    //return view('almacen.producto')->with(['nombre'=>'Televisor', 'precio'=>2500, 'marca'=>'Samsung']);
    $nombre='Televisor';
    $marca='Samsung';
    $precio=2500;
    return view('almacen.producto', compact('nombre', 'marca', 'precio'));
});

Route::get('/condicional/{nota}', function ($nota = 12) {
    return view('estructuras.condicional', compact('nota'));
});

Route::get('/control/{numero}', function ($numero = 2) {
    return view('estructuras.switch', compact('numero'));
});

Route::get('/while/{numero}', function ($numero = 2) {
    return view('estructuras.while', compact('numero'));
});

Route::get('/foreach', function () {
    $lista = ['Naranja', 'Manzana', 'Pera', 'Uva'];
    return view('estructuras.foreach', compact('lista'));
});

Route::get('/categoria', function () {
    return view('categoria');
});

Route::get('/contacto', function () {
    return view('contacto');
});