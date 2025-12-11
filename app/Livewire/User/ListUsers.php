<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;

class ListUsers extends Component
{
    public $is_EditName = false;

    public $orderByFields = ['id','name','email'];

    public string $orderByField = 'id';

    public string $orderByDirection = 'desc';

    public function searching($field)
    {
       if ($field == $this->orderByField)
       {
        $this->orderByDirection = $this->orderByDirection == 'asc' ? 'desc' : 'asc';
       }
        $this->orderByField = $field;
    }

    public string $search = '';


    public function saveName($message, User $user)
    {
        $user->update([
            'name' => $message
        ]);
    }
    public function updateSearch()
    {
        $this->resetPage();
    }
    public function deleteUser(User $user)
    {
        $user->delete();
    }

    public function editUser(User $user)
    {

        $this->dispatch('EditUser', user: $user);
    }

    #[On('StoreUser')]
    public function render()
    {
        $users = User::query()->where('name','like',"%$this->search%")->orderBy($this->orderByField, $this->orderByDirection)->paginate(15);
        return view('livewire.user.list-users',compact('users'));
    }
}
