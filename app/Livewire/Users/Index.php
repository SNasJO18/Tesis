<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination;
    
    public $search = '';
    public $confirmingUserDeletion = false;
    public $userIdToDelete = null;
    
    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function confirmUserDeletion($userId)
    {
        $this->confirmingUserDeletion = true;
        $this->userIdToDelete = $userId;
    }
    
    public function deleteUser()
    {
        $user = User::findOrFail($this->userIdToDelete);
        
        // Evitar eliminar al usuario actual
        if ($user->id === Auth::user()->id) {
            session()->flash('error', __('You cannot delete your own :name', ['name' => __('User')]));


            $this->confirmingUserDeletion = false;
            $this->userIdToDelete = null;
            return;
        }
        
        $user->delete();
        $this->confirmingUserDeletion = false;
        $this->userIdToDelete = null;
        
        session()->flash('message', __(':name deleted successfully.', ['name' => __('User')]));


    }
    
    public function render()
    {
        $users = User::where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
                    
        return view('livewire.users.index', [
            'users' => $users
        ]);
    }
}
