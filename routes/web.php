<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

route::view('/', 'welcome')->name('home');

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::view('dashboard', 'dashboard')->name('dashboard');
// });
Route::livewire('/pegawai','pages::pegawai.index')
    ->middleware(['auth', 'verified'])
    ->name('pegawai');

Route::livewire('/product','pages::product.index')
    ->middleware(['auth', 'verified'])
    ->name('product');
Route::livewire('/dashboard','pages::dashboard.index')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


require __DIR__.'/settings.php';
