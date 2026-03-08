<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});
Route::livewire('/pegawai','pages::pegawai.index')
    ->middleware(['auth', 'verified'])
    ->name('pegawai');
// volt::route('pegawai', 'pages.pegawai.index')
//     ->middleware(['auth', 'verified'])
//     ->name('pegawai');
// Route::view('/pegawai','pages::pegawai.index')
//     ->middleware(['auth', 'verified'])
//     ->name('pegawai');


require __DIR__.'/settings.php';
