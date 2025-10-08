<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\Counter;

Route::get('/', function () {
    return view('welcome');
});

//chamando o componete de forma direta na rota 

Route::get('/counter', Counter::class);
