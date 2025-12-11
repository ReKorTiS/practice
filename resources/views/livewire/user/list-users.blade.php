<div class="container m-auto">
    <h2>List Users</h2>
    <div>
        <input type="text" placeholder="Search..." wire:model.live.debounce.400ms="search" wire:keyup="updateSearch">
    </div>

    <table>
        <thead>
            <tr class="grid grid-cols-[1fr_3fr_1fr_1fr_1fr] bg-gray-800 text-white items-center">
                @foreach ($orderByFields as $item)
                <th  class="py-2 cursor pointer" wire:click="searching({{$item}})">{{$item}} <x-arrow :field="$item":orderByField="$orderByField":orderByDirection/></th>
                @endforeach
                <th>Edit UserName</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr wire:key="{{ $user->id }}" class="grid grid-cols-[1fr_3fr_1fr_1fr_1fr] text-center hover:text-white hover:bg-gray-600 items-center even:bg-gray-300">
                    <td class="py-2">{{ $user->id}}</td>

                    <td class="py-2" x-data="{edit: false}">

                        <div x-show="edit">
                            <input type="text" value="{{$user->name}}" class="border" x-ref="id_{{$user->id}}">
                            <button x-on:click="edit = false" wire:click="saveName($refs.id_{{$user->id}}.value, {{$user->id}})">Save</button>
                        </div>

                     <span x-show="!edit" x-on:dblclick="edit = true">{{ $user->name }}</span>
                     <button x-show="!edit" x-on:click="edit = true">Edit UserName</button>

                    </td>
                    <td class="py-2">{{ $user->email}}></td>
                    <td>
                        <button wire:click="editUserName({{ $user->id }})" class="bg-green-500 text-white hover:bg-red-500 cursor-pointer">Edit</button>
                    </td>
                    <td class="py-2">
                        <button wire:click="deleteUser({{ $user>id }})" class="bg-red-500 text-white hover:bg-green-500 cursor-pointer">
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>