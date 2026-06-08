<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class Create extends Component
{
    public $name;
    public $permissions = [];
    public $allPermissions;

    protected function rules()
    {
        return [
            'name' => 'required|string|min:3|max:255|unique:roles,name',
            'permissions' => 'array',
        ];
    }

    public function mount()
    {
        $this->allPermissions = Permission::all();
    }

    public function save()
    {
        $this->validate();

        $role = Role::create(['name' => $this->name]);
        $role->syncPermissions($this->permissions);

        session()->flash('message', __(':name created successfully.', ['name' => __('Role')]));


        return redirect()->route('roles.index');
    }

    public function render()
    {
        return view('livewire.roles.create');
    }
}
