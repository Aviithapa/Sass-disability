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
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;

#[Layout('livewire.layouts.app')]
class UserShow extends Component
{
    use WithFileUploads;

    public User $user;

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public string $name = '';
    public string $email = '';
    public ?string $name_nepali = '';
    public ?string $designation_nepali = '';
    public ?string $designation = '';

    public ?string $phone = null;
    public ?int $role_id = null;
    public ?int $customer_id = null;

    public $black_signature, $red_signature;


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
            'phone' => ['required', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($this->user->id)],
            'role_id' => ['nullable', 'exists:roles,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'status' => ['required', 'string'],

            'name_nepali' => ['required', 'string'],
            'designation_nepali' => ['required', 'string'],
            'designation' => ['required', 'string'],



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
        $this->designation = $a->designation;
        $this->designation_nepali = $a->designation_nepali;
        $this->name_nepali = $a->name_nepali;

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
                'designation' => $this->designation,
                'designation_nepali' => $this->designation_nepali,
                'name_nepali' => $this->name_nepali,
            ];

            User::findOrFail($this->user->id)->update($data);

            $user = User::findOrFail($this->user->id);

            if ($this->black_signature) {
                $user->clearMediaCollection('black_signature');
                $user->addMedia($this->black_signature)->toMediaCollection('black_signature');
            }


            if ($this->red_signature) {
                $user->clearMediaCollection('red_signature');
                $user->addMedia($this->red_signature)->toMediaCollection('red_signature');
            }

            DB::commit();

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
