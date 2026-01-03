<?php

namespace App\Livewire\Disability\Applicants;

use App\Models\Applicant;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('livewire.layouts.app')]
class ApplicantIndex extends Component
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
    public function applicants()
    {
        return Applicant::where(function ($q) {
            $q->where('full_name_np', 'like', "%{$this->search}%")
                ->orWhere('full_name_en', 'like', "%{$this->search}%")
                ->orWhere('citizenship_number', 'like', "%{$this->search}%")
                ->orWhere('blood_group', 'like', "%{$this->search}%")
                ->orWhere('status', 'like', "%{$this->search}%");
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
        $applicant = Applicant::withTrashed()->find($id);

        $applicant->delete();

        $this->dispatch('alert', status: 'success', message: 'Applicant deleted successfully.');
    }

    #[Title('disability.group')]
    public function render()
    {
        return view('livewire.disability.applicants.applicant-index');
    }
}
