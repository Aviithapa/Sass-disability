<?php

namespace App\Livewire\Customers;

use App\Models\Customer as ModelsCustomer;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('livewire.layouts.app')]
class Customer extends Component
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
    public function customers()
    {
        return ModelsCustomer::where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%");
            })
            ->latest()
            ->paginate($this->perPage);
    }

    public function confirmDelete(int $id)
    {
        $this->updateId = $id;

        $this->dispatch('confirm-delete', id: $id);
    }

    #[On('item-destroy')]
    public function delete(int $id)
    {
        $customer = ModelsCustomer::withTrashed()->find($id);

        $customer->delete();

        $this->dispatch('alert', status: 'success', message: 'Customer deleted successfully.');
    }

    #[Title('customers')]
    public function render()
    {
        return view('livewire.customers.customer');
    }
}
