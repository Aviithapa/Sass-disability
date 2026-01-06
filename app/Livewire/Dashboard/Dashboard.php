<?php

namespace App\Livewire\Dashboard;

use App\Models\DisabilityType;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('livewire.layouts.app')]
class Dashboard extends Component
{
    #[Computed]
    public function countsByCategory()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        return DisabilityType::where('type', 'severity_of_disability')
            ->withCount([
                'applicantDetails as applicant_details_count' => function ($query) use ($isSuperAdmin, $user) {
                    if (!$isSuperAdmin) {
                        $query->where('customer_id', $user->customer_id);
                    }
                },
            ])
            ->get();
    }

    #[Computed]
    public function natureOfDisability()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        return DisabilityType::where('type', 'nature_of_disability')
            ->withCount([
                'applicantDetailsBasedOnNatureOfDisability as applicant_details_based_on_nature_of_disability_count' => function ($query) use ($isSuperAdmin, $user) {
                    if (!$isSuperAdmin) {
                        $query->where('customer_id', $user->customer_id);
                    }
                },
            ])
            ->get();
    }

    #[Title('dashboard')]
    public function render()
    {
        return view('livewire.dashboard.dashboard');
    }
}
