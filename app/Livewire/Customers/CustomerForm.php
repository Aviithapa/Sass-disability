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
class CustomerForm extends Component
{
    public ?int $editingId = null;

    public string $name = '';
    public string $email = '';
    public ?string $phone = null;
    public ?string $website = null;
    public ?string $address = null;

    public ?int $province_id = null;
    public ?int $district_id = null;
    public ?int $municipality_id = null;

    public string $status = CustomerStatus::INACTIVE->value;

    #[Computed()]
    public function municipalities()
    {
        return Municipality::select('id', 'name_en')->orderBy('name_en')->get();
    }

    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', Rule::unique('customers', 'email')->ignore($this->editingId)],
            'phone' => ['nullable', 'string', 'max:20'],
            'website' => ['nullable', 'url'],
            'address' => ['nullable', 'string'],

            'municipality_id' => ['nullable', 'exists:municipalities,id'],

            'status' => ['required', Rule::in(array_column(CustomerStatus::cases(), 'value'))],
        ];
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'website' => $this->website,
            'address' => $this->address,
            'province_id' => $this->province_id,
            'district_id' => $this->district_id,
            'municipality_id' => $this->municipality_id,
            'status' => $this->status,
        ];

        if ($this->editingId) {
            Customer::findOrFail($this->editingId)->update($data);
            session()->flash('message', __('customer.edit_customer') . ' ' . __('updated'));
        } else {
            Customer::create($data);
            session()->flash('message', __('customer.add_customer') . ' ' . __('successfully'));
        }

        $this->resetInput();
        $this->emit('customerSaved'); // optional event
    }

    public function edit(Customer $customer)
    {
        $this->editingId = $customer->id;
        $this->name = $customer->name;
        $this->email = $customer->email;
        $this->phone = $customer->phone;
        $this->website = $customer->website;
        $this->address = $customer->address;
        $this->province_id = $customer->province_id;
        $this->updatedProvinceId();
        $this->district_id = $customer->district_id;
        $this->updatedDistrictId();
        $this->municipality_id = $customer->municipality_id;
    }

    public function resetInput()
    {
        $this->editingId = null;
        $this->name = '';
        $this->email = '';
        $this->phone = null;
        $this->website = null;
        $this->address = null;
        $this->province_id = null;
        $this->district_id = null;
        $this->municipality_id = null;
        $this->status = CustomerStatus::INACTIVE->value;
    }


    #[Title('customers')]
    public function render()
    {
        return view('livewire.customers.customer-form');
    }
}
