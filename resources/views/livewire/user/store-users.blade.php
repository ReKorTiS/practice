<div>
    @if ($isEdit)
        <h2>Edit UserName</h2>

        <div>
            <input type="text" wire:model="name" placeholder="edit username">
            @error('name')
                <span class="text-red-400">{{$message}}</span>
            @enderror
            <button wire:click="save">Save</button>
        </div>
    @else
        <h2>Store User</h2>

        <div>
            <input type="text" wire:model="name" placeholder="username">
            @error('name')
                <span class="text-red-400">{{$message}}</span>
            @enderror
            <input type="email" wire:model="email" placeholder="email">
            @error('top')
                <span class="text-red-400">{{$message}}</span>
            @enderror
            <button wire:click="storeUser">Save</button>
        </div>
    @endif
</div>