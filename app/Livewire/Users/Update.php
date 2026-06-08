<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class Update extends Component
{
    public User $user;
    public $name;
    public $email;
    public $password = '';
    public $password_confirmation = '';
    public $updatePassword = false;
    public $selectedRole = '';
    public $allRoles;
    
    public $last_name = '';
    public $dni = '';
    public $gender = 'male';
    public $age = 18;
    public $place_of_birth = '';
    public $birthdate = '';
    public $address = '';
    public $phone = '';
    public $academic_year = '1er Año';
    public $academic_section = '1';

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|min:3|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($this->user->id)],
            'selectedRole' => 'required|string',
            'last_name' => 'required|string|max:255',
            'dni' => ['required', 'string', 'min:7', 'max:8', Rule::unique('users')->ignore($this->user->id)],
            'gender' => 'required|string|in:male,female',
            'age' => 'required|integer|min:15|max:100',
            'place_of_birth' => 'required|string|max:100',
            'birthdate' => 'required|date',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ];
        
        if ($this->selectedRole === 'estudiante') {
            $rules['academic_year'] = 'required|in:1er Año,2do Año,3er Año,4to Año,5to Año';
            $rules['academic_section'] = 'required|integer|min:1';
        }
        
        if ($this->updatePassword) {
            $rules['password'] = ['required', 'confirmed', Password::defaults()];
        }
        
        return $rules;
    }
    
    public function mount(User $user)
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->last_name = $user->last_name;
        $this->dni = $user->dni;
        $this->gender = $user->gender;
        $this->age = $user->age;
        $this->place_of_birth = $user->place_of_birth;
        $this->birthdate = $user->birthdate ? $user->birthdate->format('Y-m-d') : '';
        $this->address = $user->address;
        $this->phone = $user->phone;
        $this->academic_year = $user->academic_year ?? '1er Año';
        $this->academic_section = $user->academic_section ?? '1';
        
        $superAdmin = Role::where('name', 'super-admin')->first();
        $otherRoles = Role::where('name', '!=', 'super-admin')->orderBy('name')->get();
        $this->allRoles = collect([$superAdmin])->merge($otherRoles)->filter();
        
        $this->selectedRole = $user->roles->first()->name ?? '';
    }
    
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }
    
    public function update()
    {
        $this->validate();
        
        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'last_name' => $this->last_name,
            'dni' => $this->dni,
            'gender' => $this->gender,
            'age' => $this->age,
            'place_of_birth' => $this->place_of_birth,
            'birthdate' => $this->birthdate,
            'address' => $this->address,
            'phone' => $this->phone,
        ];
        
        if ($this->selectedRole === 'estudiante') {
            $data['academic_year'] = $this->academic_year;
            $data['academic_section'] = $this->academic_section;
        } else {
            $data['academic_year'] = null;
            $data['academic_section'] = null;
        }
        
        if ($this->updatePassword) {
            $data['password'] = Hash::make($this->password);
        }
        
        $this->user->update($data);
        $this->user->syncRoles([$this->selectedRole]);
        
        session()->flash('success', __('Usuario actualizado exitosamente.'));
        return redirect()->route('users.index');
    }
    
    public function render()
    {
        return view('livewire.users.update');
    }
}