<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    //tudo oque for declarado nesse espaço
    //que tiver a diretiva public estara automaticamente 
    //disponivel para a view , sem que eu precise mandar pra ela 
     

    public $count = 1;

    public function increment(){
         $this->count ++;
    }

     public function decrement(){
         $this->count --;
    }

    public function render()
    {
        return view('livewire.counter');
    }
}
