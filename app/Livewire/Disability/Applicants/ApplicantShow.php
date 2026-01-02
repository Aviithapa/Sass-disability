<?php

namespace App\Livewire\Disability\Applicants;

use App\Models\Applicant;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('livewire.layouts.app')]
class ApplicantShow extends Component
{
    public Applicant $applicant;

    #[Title('disability.group')]
    public function render()
    {
        return view('livewire.disability.applicants.applicant-show');
    }
}
