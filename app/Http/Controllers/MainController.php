<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function Home(){

        //passando um array de variáveis para que seja lido pelo componente 
        $data="valor do controller";
        return view('home')->with(compact('data'));
    }
}
