

<div class="d-flex justify-content-around gap-5 mb-3">
    <button type="button" class="btn btn-primary px-5" wire:click="decrement">Decrement</button>
    <h1>Contador: {{ $count }}</h1>
    <button type="button" class="btn btn-primary px-5" wire:click="increment">Increment</button>
</div>