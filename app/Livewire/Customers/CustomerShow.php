<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

use function Symfony\Component\Clock\now;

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

    public function download()
    {
        try {
            $date = now();
            $formattedDate = $date->format('m/d/Y');
            $pdf = Pdf::loadView('pdf.purposal', [
                'title' => $this->customer->name,
                'date' => $formattedDate
            ])
                ->setPaper('a4') // Set paper size to A4
                ->setOption('margin-top', 0) // Optional: Adjust margins
                ->setOption('margin-bottom', 0);

            $fileName = 'Purposal ' . $this->customer->name . ' .pdf';

            return response()->streamDownload(function () use ($pdf) {
                echo $pdf->stream();
            }, $fileName);
        } catch (\Throwable $e) {
            $this->dispatch('alert', status: 'error', message: 'PDF could not be generated due to memory or processing limitations. ' . $e->getMessage());
            return;
        }
    }

    #[Title('customers')]
    public function render()
    {
        return view('livewire.customers.customer-show');
    }
}
