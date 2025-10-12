<x-layouts.main-layout>
     <div class="display-6 text-center">CLIENTES</div>
     <hr>
     <p>Lista de clientes</p>
     <hr>
     @foreach($clients as $client)
      {{-- <livewire:client-component :$client />  --}} 
      
       @livewire('client-component',['client'=> $client], key($client['id']))
       
     @endforeach
</x-layouts.main-layout>
