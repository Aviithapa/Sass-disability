<?php

namespace App\Livewire\Disability\Applicants;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('livewire.layouts.app')]
class ApplicantIndex extends Component
{
    #[Title('disability.group')]
    public function render()
    {
        return view('livewire.disability.applicants.applicant-index');
    }
}
