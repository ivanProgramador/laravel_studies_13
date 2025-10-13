<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

class FullPageComponent extends Component
{
    #[Layout('components.layouts.new_app')]
    public function render()
    {
        return view('livewire.full-page-component');
    }
}
