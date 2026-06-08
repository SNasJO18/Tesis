<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class Create extends Component
{
    public $name = '';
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
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $selectedRole = '';
    
    public $allRoles;
    
    public function mount()
    {
        $this->allRoles = Role::whereIn('name', ['super-admin', 'profesor', 'estudiante'])
                          ->orderByRaw("name = 'super-admin' DESC, name ASC")
                          ->get();
    }
    
    protected function rules()
    {
        $roleNames = $this->allRoles->pluck('name')->toArray();
        
        return [
            'name' => 'required|string|min:3|max:255',
            'last_name' => 'required|string|max:255',
            'dni' => 'required|string|min:7|max:8|unique:users,dni',
            'gender' => 'required|string|in:male,female',
            'age' => 'required|integer|min:15|max:100',
            'place_of_birth' => 'required|string|max:100',
            'birthdate' => 'required|date',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::defaults()],
            'selectedRole' => ['required', 'string', 'in:'.implode(',', $roleNames)],
            'academic_year' => 'nullable|in:1er Año,2do Año,3er Año,4to Año,5to Año',
            'academic_section' => 'nullable|integer|min:1',
        ];
    }
    
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }
    
    public function save()
    {
        $validatedData = $this->validate();
        
        $userData = [
            'name' => $this->name,
            'last_name' => $this->last_name,
            'dni' => $this->dni,
            'gender' => $this->gender,
            'age' => $this->age,
            'place_of_birth' => $this->place_of_birth,
            'birthdate' => $this->birthdate,
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'academic_year' => $this->academic_year,
            'academic_section' => $this->academic_section,
        ];
        
        $user = User::create($userData);
        $user->assignRole($this->selectedRole);
        
        session()->flash('success', __('Usuario creado exitosamente.'));
        
        return redirect()->route('users.index');
    }
    
    public function render()
    {
        return view('livewire.users.create');
    }
}