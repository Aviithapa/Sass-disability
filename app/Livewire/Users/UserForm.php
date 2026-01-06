<?php

namespace App\Livewire\Users;

use App\Enums\CustomerStatus;
use App\Models\Customer;
use App\Models\Municipality;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Spatie\Permission\Models\Role;

#[Layout('livewire.layouts.app')]
class UserForm extends Component
{
    public ?User $user = null;

    public ?int $editingId = null;

    public string $name = '';
    public string $email = '';
    public ?string $phone = null;
    public ?int $role_id = null;
    public ?string $password = null;
    public ?string $password_confirmation = null;
    public ?int $customer_id = null;

    public function mount()
    {
        if($this->user){
            $this->loadData();
        }
    }

    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('customers', 'email')->ignore($this->editingId)],
            'phone' => ['required', 'string', 'max:20'],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => [$this->editingId ? 'nullable' : 'required', 'confirmed', 'min:8'],
        ];
    }

    public function loadData()
    {
        $a = $this->user;
        $this->name = $a->user;
        $this->email = $a->email;
        $this->role_id = $a->role;
        $this->phone = $a->phone;
        $this->customer_id = $a->customer_id;
    }

    #[Computed]
    public function roles()
    {
        return Role::select('id', 'name')->orderBy('name')->get();
    }

    #[Computed]
    public function customers()
    {
        return Customer::select('id', 'name')->orderBy('name')->get();
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'email_verified_at' => now(),
            'status' => 'active',
            'customer_id' => $this->customer_id,
        ];

        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId)->update($data);
        } else {
            $user = User::create($data);
        }

        $role = Role::findById($this->role_id);
        $user->syncRoles([$role->name]);

        $this->resetInput();

        return redirect()->route('dashboard.users.index');
    }

    public function resetInput()
    {
        $this->editingId = null;
        $this->name = '';
        $this->email = '';
        $this->phone = null;
    }

    #[Title('users')]
    public function render()
    {
        return view('livewire.users.user-form');
    }
}
