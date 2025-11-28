<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

class Users extends Component
{
    use WithPagination;

    public $name, $email, $password, $role = 'user';
    public $userId;
    public $isOpen = false;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->userId,
            'role' => 'required|in:admin,user',
            'password' => $this->userId ? 'nullable|min:8' : 'required|min:8',
        ];
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->role = 'user';
        $this->userId = null;
        $this->resetErrorBag();
    }

    public function store()
    {
        $validatedData = $this->validate();

        if ($this->userId) {
            $user = User::find($this->userId);
            $userData = [
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
            ];
            if ($this->password) {
                $userData['password'] = bcrypt($this->password);
            }
            $user->update($userData);
            session()->flash('message', 'User updated successfully.');
        } else {
            User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => bcrypt($this->password),
                'role' => $this->role,
            ]);
            session()->flash('message', 'User created successfully.');
        }

        $this->closeModal();
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->openModal();
    }

    public function delete($id)
    {
        if ($id === auth()->id()) {
            return; // Prevent self-deletion
        }

        $user = User::find($id);
        
        if ($user) {
            $user->delete();
            session()->flash('message', 'User deleted successfully.');
        }
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        $users = User::latest()->paginate(10);

        return view('livewire.users', [
            'users' => $users
        ]);
    }
}
