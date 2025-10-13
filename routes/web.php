<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;


use App\Livewire\Counter;
use App\Livewire\FullPageComponent;
use Illuminate\Routing\Route as RoutingRoute;
use PhpParser\Node\Stmt\Echo_;

Route::get('/',[MainController::class,'home']);

//chamando o componete de forma direta na rota 

Route::get('/counter', Counter::class);

Route::get('/clients',[MainController::class,'showClients']);

Route::get('/full-page/{number1}/{number2}/',FullPageComponent::class);
