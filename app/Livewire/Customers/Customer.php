<?php

namespace App\Livewire\Customers;

use App\Models\Customer as ModelsCustomer;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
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

    #[Title('customers')]
    public function render()
    {
        return view('livewire.customers.customer');
    }
}
