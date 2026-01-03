<?php

namespace App\Livewire\Dashboard;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('livewire.layouts.app')]
class Dashboard extends Component
{


    #[Title('dashboard')]
    public function render()
    {
        return view('livewire.dashboard.dashboard');
    }
}
