<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class MainController extends Controller
{
    public function Home(){

        //passando um array de variáveis para que seja lido pelo componente 
        $data="valor do controller";
        return view('home')->with(compact('data'));
    }

    public function showClients(): View
    {
      $clients=[
          ['name'=>'Cliente1','phone'=>'123456789'],
          ['name'=>'Cliente2','phone'=>'123456790'],
          ['name'=>'Cliente3','phone'=>'125456791'],
          ['name'=>'Cliente4','phone'=>'123456793'],
          ['name'=>'Cliente5','phone'=>'123456797'],
      ];

       return view('clients',compact('clients'));
    }

   
}
