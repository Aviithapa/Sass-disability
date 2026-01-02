<?php

namespace App\Livewire\Customers;

use App\Enums\CustomerStatus;
use App\Models\Customer;
use App\Models\Municipality;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
#[Layout('livewire.layouts.app')]
class CustomerShow extends Component
{
    #[Title('customers')]
    public function render()
    {
        return view('livewire.customers.customer-show');
    }
}
