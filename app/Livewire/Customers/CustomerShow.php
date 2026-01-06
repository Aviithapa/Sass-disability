<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('livewire.layouts.app')]
class CustomerShow extends Component
{
    use WithPagination;

    public Customer $customer;

    #[Url]
    public $search = '';

    #[Url]
    public $perPage = 10;

    #[Computed]
    public function users()
    {
        $query = User::query()
            ->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%");
            })
            ->where('customer_id', $this->customer->id);

        return $query->latest()->paginate($this->perPage);
    }

    #[Title('customers')]
    public function render()
    {
        return view('livewire.customers.customer-show');
    }
}
