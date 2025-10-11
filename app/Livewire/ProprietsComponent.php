<?php

namespace App\Livewire;

use Livewire\Component;

class ProprietsComponent extends Component
{
    public $value1 = "prop com valor definido";
    public $value3,$value4;

    public function mount($value3,$value4){

        $this->value3 = $value3;
        $this->value4 = $value4;
         
    }

    public function render()
    {
        //no caso uma propridade passada dentro do render
        //não fica disponivel de forma automatica 
        //para a view então eu tenho que usar o with 
        //pra fazer o envio 
        
        
        $value2 = "prop passada dentro do metodo render";

        return view('livewire.propriets-component')->with('value2',$value2);
    }
}
