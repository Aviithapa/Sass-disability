<?php

namespace App\Livewire\Customers;

use App\Enums\CustomerStatus;
use App\Models\Customer;
use App\Models\Municipality;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;

#[Layout('livewire.layouts.app')]
class CustomerForm extends Component
{
    use WithFileUploads;

    public ?int $editingId = null;
    public $customer;

    public string $name = '';
    public string $email = '';
    public ?string $phone = null;
    public ?string $website = null;
    public ?string $address = null;

    public ?int $province_id = null;
    public ?int $district_id = null;
    public ?int $municipality_id = null;

    public $logo, $stamp;

    public string $status = CustomerStatus::INACTIVE->value;

    public function mount($id = null)
    {
        $this->editingId = $id;

        if ($this->editingId) {
            $this->customer = Customer::findOrFail($this->editingId);
            $this->loadData();
        }
    }

    #[Computed]
    public function municipalities()
    {
        return Municipality::select('id', 'name_en')->orderBy('name_en')->get();
    }

    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('customers', 'email')->ignore($this->editingId)],
            'phone' => ['required', 'string', 'max:20'],
            'website' => ['nullable', 'url'],
            'address' => ['required', 'string'],
            'municipality_id' => ['required', 'exists:municipalities,id'],
            'logo' => [$this->editingId ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'stamp' => [$this->editingId ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status' => ['required', Rule::in(array_column(CustomerStatus::cases(), 'value'))],
        ];
    }

    public function loadData()
    {
        $c = $this->customer;
        $this->name = $c->name;
        $this->email = $c->email;
        $this->phone = $c->phone;
        $this->address = $c->address;
        $this->website = $c->website;
        $this->municipality_id = $c->municipality_id;
        $this->status = $c->status->value;
    }

    public function save()
    {
        $this->validate();

        DB::beginTransaction();

        try {
            $municipality = Municipality::with('district')->findOrFail($this->municipality_id);
            $data = [
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'website' => $this->website,
                'address' => $this->address,
                'province_id' => $municipality->district->province_id,
                'district_id' => $municipality->district->id,
                'municipality_id' => $this->municipality_id,
                'status' => $this->status,
            ];

            if ($this->editingId) {
                $customer = Customer::findOrFail($this->editingId);
                $customer->update($data);
            } else {
                $customer = Customer::create($data);
                $user = User::where('email', $this->email)->first();

                if (!$user) {
                    $user = User::create([
                        'name' => $this->name,
                        'email' => $this->email,
                        'phone' => $this->phone,
                        'password' => Hash::make('password@123'), // or random password
                        'status' => 'active',
                        'customer_id' => $customer->id,
                    ]);

                    // Assign ADMIN role
                    $user->assignRole('admin');
                }
            }

            if ($this->logo) {
                $customer->clearMediaCollection('logo');
                $customer->addMedia($this->logo)->toMediaCollection('logo');
            }


            if ($this->stamp) {
                $customer->clearMediaCollection('stamp');
                $customer->addMedia($this->stamp)->toMediaCollection('stamp');
            }

            DB::commit();

            // Uploaded temp files have been moved into the media library; don't try to preview them again
            $this->reset('logo', 'stamp');

            session()->flash('success', $this->editingId ? 'Customer updated successfully.' : 'Customer saved successfully.');

            return redirect()->route('dashboard.customers.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Customer Save Error: ' . $e->getMessage(), [
                'customer_id' => $this->editingId,
                'trace' => $e->getTraceAsString(),
            ]);
            $this->dispatch('alert', status: 'error', message: 'Failed to save customer. Please try again.');
        }
    }

    public function resetInput()
    {
        $this->resetValidation();
        $this->logo = null;
        $this->stamp = null;

        // On the edit page, "Reset" restores the saved values instead of turning the form into a create form.
        if ($this->editingId) {
            $this->customer = Customer::findOrFail($this->editingId);
            $this->loadData();
            return;
        }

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
