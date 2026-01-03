<?php

namespace App\Livewire\Users;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Layout('livewire.layouts.app')]
class UserShow extends Component
{
    public User $user;

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public string $name = '';
    public string $email = '';
    public ?string $phone = null;
    public ?int $role_id = null;
    public ?int $customer_id = null;

    public ?string $status = null;

    public function mount()
    {
        $this->loadData();
    }

    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->user->id)],

            // Unique phone, ignore current user
            'phone' => ['required', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($this->user->id)],
            'role_id' => ['nullable', 'exists:roles,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'status' => ['required', 'string'],
        ];
    }

    public function loadData()
    {
        $a = $this->user;
        $this->name = $a->name;
        $this->email = $a->email;
        $this->role_id = $a->role;
        $this->phone = $a->phone;
        $this->customer_id = $a->customer_id;
        $this->status = $a->status;
        $role = $this->user->roles()->first();
        $this->role_id = $role ? $role->id : null;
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

    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed', // confirmed checks password_confirmation
        ]);

        // 🔐 Check current password
        if (!Hash::check($this->current_password, $this->user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        $this->user->update([
            'password' => Hash::make($this->password),
        ]);

        // Reset fields
        $this->reset(['current_password', 'password', 'password_confirmation']);

        session()->flash('message', 'Password updated successfully.');
    }

    public function update()
    {
        $this->validate();
        try {
            DB::beginTransaction();
            $data = [
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'status' => $this->status,
                'customer_id' => $this->customer_id,
            ];

            User::findOrFail($this->user->id)->update($data);

            // if ($this->role_id) {
            //     $role = Role::findById($this->role_id);
            //     $user->syncRoles([$role->name]);
            // }
            DB::commit();
            // $this->reset(['name', 'email', 'phone', 'status', 'customer_id']);

            $this->dispatch('alert', status: 'success', message: 'User updated successfully.');

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Applicant Save Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            $this->dispatch('alert', status: 'error', message: 'Failed to update user. Please try again.');
        }
    }

    #[Title('users')]
    public function render()
    {
        return view('livewire.users.user-show');
    }
}
