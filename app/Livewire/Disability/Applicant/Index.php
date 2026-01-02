<?php

namespace App\Livewire\Disability\Applicant;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('livewire.layouts.app')]
class Index extends Component
{
    #[Title('disability.applicants')]
    public function render()
    {
        return view('livewire.disability.applicant.index');
    }
}
