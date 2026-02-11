<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
});

Route::get('/muebleSala', function () {
    return view('muebleSala');
});

Route::get('/sillas', function () {
    return view('sillas');
});

Route::get('/sillones', function () {
    return view('sillones');
});

Route::get('/contacto', function () {
    return view('contacto');
});

Route::get('/producto/{slug}', function ($slug) {
    $product = \App\Helpers\ProductData::findBySlug($slug);

    if (!$product) {
        abort(404);
    }

    $relatedProducts = \App\Helpers\ProductData::getRelated($slug, 3);

    return view('productoDetalle', [
        'product' => $product,
        'relatedProducts' => $relatedProducts
    ]);
});