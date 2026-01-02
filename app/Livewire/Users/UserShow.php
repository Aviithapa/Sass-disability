<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('livewire.layouts.app')]
class UserShow extends Component
{
    public User $user;

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    protected function rules()
    {
        return [
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ];
    }

    public function updatePassword()
    {
        $this->validate();

        // 🔐 Check current password
        if (!Hash::check($this->current_password, $this->user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        // 🔐 Update password
        $this->user->update([
            'password' => Hash::make($this->password),
        ]);

        // Reset fields
        $this->reset(['current_password', 'password', 'password_confirmation']);

        session()->flash('message', 'Password updated successfully.');
    }

    #[Title('users')]
    public function render()
    {
        return view('livewire.users.user-show');
    }
}
