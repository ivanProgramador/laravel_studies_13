<?php

namespace App\Livewire;

use Livewire\Component;

class InlineComponent extends Component
{
    public string $nome = 'Valor da propriedade';

    public string $value,$php_value;

    public function mount(string $value = '', string $php_value = '')
      {
             $this->value = $value;
             $this->php_value = $php_value;
      }

    public function render()
    {
        return <<<'HTML'
        <div>
           <p class="display-6 text-center text-info">Conteudo do componente inline</p>

           <p class="display-6 text-center text-info">{{ $nome }}</p>

           <h3>Os valores abaixo vieram da função mount </h3>
           <p class="display-6 text-center text-info"> {{ $value }}</p>
           <p class="display-6 text-center text-info"> valor da variavel(PHP) {{ $php_value }}</p>

        </div>
        HTML;
    }
}
