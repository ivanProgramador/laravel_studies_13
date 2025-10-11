<?php

namespace App\Livewire;

use Livewire\Component;

class ClientsComponent extends Component
{
   public $client;

    public function mount($client){
        $this->client = $client;

    }

    public function render()
    {
        return view('livewire.clients-component');
    }
}
