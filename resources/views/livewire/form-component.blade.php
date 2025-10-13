<div>
    <form wire:submit="SubmitForm" >
        <input wire:model="name" type="text"    placeholder="name">
        <input wire:model="email" type="email"  placeholder="E-mail">
        <button>Submit</button>
    </form>
    <hr>
    <p>Nome: {{ $name }}</p>
    <p>E-mail: {{ $email }} </p>

</div>
