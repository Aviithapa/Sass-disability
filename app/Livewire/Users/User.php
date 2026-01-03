<?php

namespace App\Livewire\Users;

use App\Models\User as ModelsUser;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('livewire.layouts.app')]
class User extends Component
{
    use WithPagination;

    #[Url]
    public $search = '';

    #[Url]
    public $perPage = 10;

    protected $queryString = ['search', 'perPage'];

    public ?int $updateId = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    #[Computed]
    public function users()
    {
        $user = Auth::user();
        $query = ModelsUser::query()->where(function ($q) {
            $q->where('name', 'like', "%{$this->search}%");
        });
        if ($user->hasAnyRole(['User', 'Admin'])) {
            if ($user && $user->customer_id) {
                $query->where('customer_id', $user->customer_id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        return $query->latest()->paginate($this->perPage);
    }

    public function confirmDelete(int $id)
    {
        $this->updateId = $id;

        $this->dispatch('confirm-delete', id: $id);
    }

    #[On('item-destroy')]
    public function delete(int $id)
    {
        $applicant = ModelsUser::withTrashed()->find($id);

        $applicant->delete();

        $this->dispatch('alert', status: 'success', message: 'Applicant deleted successfully.');
    }

    #[Title('users')]
    public function render()
    {
        return view('livewire.users.user');
    }
}
