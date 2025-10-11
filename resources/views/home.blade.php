<x-layouts.main-layout>
    <div class="display-6 text-center" >Livewire </div>
    <hr>
   {{--  @livewire('counter');--}}
    <hr>
    <p>INLINE COMPONENT</p>
    <hr>
   {{--
               @php
                $php_value = "Valor em php";   
               @endphp


               <livewire:inline-component value="valor direto" />
               <livewire:inline-component :php_value="$php_value" />  
    --}}

    <livewire:propriets-component />
    
    
    
   
</x-layouts.main-layout>
