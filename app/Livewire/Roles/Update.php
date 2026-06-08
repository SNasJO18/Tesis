<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class Update extends Component
{
    public $role;
    public $name;
    public $permissions = [];
    public $allPermissions;

    protected function rules()
    {
        return [
            'name' => 'required|string|min:3|max:255|unique:roles,name,' . $this->role->id,
            'permissions' => 'array',
        ];
    }

    public function mount(Role $role)
    {
        $this->role = $role;
        $this->allPermissions = Permission::all();

        $this->name = $role->name;
        $this->permissions = $role->permissions->pluck('name')->toArray();
    }

    public function save()
    {
        $this->validate();

        // Actualiza el nombre del rol
        $this->role->name = $this->name;

        // Guarda el rol
        $this->role->save(); // Asegúrate de guardar los cambios

        // Sincroniza los permisos
        $this->role->syncPermissions($this->permissions);

        // Mensaje de éxito
        session()->flash('message', __(':name updated successfully.', ['name' => __('Role')]));

        // Redirige a la lista de roles
        return redirect()->route('roles.index');
    }

    public function render()
    {
        return view('livewire.roles.update');
    }
}