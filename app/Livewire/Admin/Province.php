<?php

namespace App\Livewire\Admin;

use App\Enums\DisabilityTypeEnum;
use App\Models\DisabilityType;
use App\Models\Province as ModelsProvince;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('livewire.layouts.app')]
class Province extends Component
{
    use WithPagination;

    #[Url]
    public $search = '';

    #[Computed]
    public function provinces()
    {
        return ModelsProvince::where(function ($q) {
                $q->where('name_en', 'like', "%{$this->search}%")->orWhere('name_np', 'like', "%{$this->search}%");
            })
            ->latest()
            ->get();
    }

    #[Title('provinces')]
    public function render()
    {
        return view('livewire.admin.province');
    }
}
