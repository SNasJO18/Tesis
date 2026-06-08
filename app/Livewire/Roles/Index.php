<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmingRoleDeletion = false;
    public $roleIdToDelete = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmRoleDeletion($roleId)
    {
        $this->confirmingRoleDeletion = true;
        $this->roleIdToDelete = $roleId;
    }

    public function deleteRole()
    {
        Role::findOrFail($this->roleIdToDelete)->delete();
        $this->confirmingRoleDeletion = false;
        $this->roleIdToDelete = null;

        session()->flash('message', __(':name deleted successfully.', ['name' => __('Role')]));

    }

    public function render()
    {
        $roles = Role::where('name', 'like', '%' . $this->search . '%')->paginate(10);

        return view('livewire.roles.index', [
            'roles' => $roles,
        ]);
    }
}
