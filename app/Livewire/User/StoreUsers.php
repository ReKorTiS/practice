<?php

namespace App\Livewire;
use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;

class StoreUsers extends Component
{
    public User $user;

    public string $name = '';
    public $email = '';
    public $edit = false;

    public function storeUser()
    {
        $valideted = $this->validate();

        User::query()->create($valideted);

        $this->reset();

        $this->dispatch('StoreUser');
    }


    #[On("EditUser")]
    public function editUserName(User $user)
    {

        $this->isEdit = true;
        $this->user = $user;
        $this->name = $user->name;
    }

    public function save()
    {
        $this->validate();
        $this->user->update(
            [
                'name' => $this->name,
                'email' => $this->email,
            ]);
        $this->reset();

        $this->dispatch('StoreUser');
    }

    public function rules()
    {
        return [
            'name' => ['required','string','min:3'],
            'email' => ['required'],
        ];
    }

    public function render()
    {
        return view('livewire.user.store-users');
    }
}