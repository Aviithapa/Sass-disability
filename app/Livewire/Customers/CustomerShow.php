<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
#[Layout('livewire.layouts.app')]
class CustomerShow extends Component
{
    public Customer $customer;

    #[Title('customers')]
    public function render()
    {
        return view('livewire.customers.customer-show');
    }
}
