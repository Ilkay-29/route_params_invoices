<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;

// Homepagina
Route::get('/', [InvoiceController::class, 'index'])->name('home');

// Category products pagina
Route::get('/category_products', [InvoiceController::class, 'show'])->name('category_products');

// (de rest van je offertes-routes mag je laten staan)
$offertes = [
    "of12872" => ["offertenummer" => "of12872", "klant" => "Van Meer Solutions", "bedrag" => 1500.50],
    "of10632" => ["offertenummer" => "of10632", "klant" => "Groene vingers", "bedrag" => 1200.00],
    "of28003" => ["offertenummer" => "of28003", "klant" => "Mario's pizza", "bedrag" => 2500.75],
    "of10891" => ["offertenummer" => "of10891", "klant" => "Blauwwater Consulting", "bedrag" => 1750.00],
];

Route::get('/offertes', function() use ($offertes) {
    return view('invoices', ['offertes' => $offertes]);
});

Route::get('/offertes/{id}', function($id) use ($offertes) {
    if (!isset($offertes[$id])) {
        abort(404);
    }
    return view('invoice_detail', ['offerte' => $offertes[$id]]);
});
