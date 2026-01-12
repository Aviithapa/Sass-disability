<?php

namespace App\Livewire\Disability\Applicants;

use App\Enums\ApplicantStatus;
use App\Models\Applicant;
use App\Models\DisabilityType;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('livewire.layouts.app')]
class ApplicantShow extends Component
{
    use WithFileUploads;

    public Applicant $applicant;

    public $incapacitated_base_disability_type_id, $disability_type_id;
    public $decision;
    public $approved_date, $card_number;

    protected function rules()
    {
        return [
            'incapacitated_base_disability_type_id' => 'required|exists:disability_types,id',
            'disability_type_id' => 'required|exists:disability_types,id',
            'decision' => 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'approved_date' => 'required|date',
            'card_number' => 'required'
        ];
    }

    #[Computed]
    public function disabilityType()
    {
        return DisabilityType::nature()->get();
    }

    #[Computed]
    public function disabilityGroup()
    {
        return DisabilityType::severity()->get();
    }

    public function store()
    {
        $this->validate();
        try {
            // Update applicant
            $this->applicant->update([
                'disability_type_id' => $this->disability_type_id,
                'incapacitated_base_disability_type_id' => $this->incapacitated_base_disability_type_id,
                'approved_date' => $this->approved_date,
                'status' => ApplicantStatus::APPROVED,
                'card_number' => $this->card_number
            ]);

            // Save uploaded media
            if ($this->decision) {
                $this->applicant->addMedia($this->decision)->toMediaCollection('decision');
            }

            return redirect()->route('dashboard.disability.applicant.show', $this->applicant) ;
            $this->dispatch('alert', status: 'success', message: 'Applicant approved successfully.');
        } catch (\Exception $e) {
            Log::error('Applicant Save Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            $this->dispatch('alert', status: 'error', message: 'Failed to save applicant. Please try again.');
        }
    }

    #[Title('disability.group')]
    public function render()
    {
        return view('livewire.disability.applicants.applicant-show');
    }
}
