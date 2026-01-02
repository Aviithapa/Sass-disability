<?php

namespace App\Livewire\Admin;

use App\Models\Ward;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('livewire.layouts.app')]
class Wards extends Component
{
    use WithPagination;

    #[Url]
    public $search = '';

    #[Computed]
    public function districts()
    {
        return Ward::where(function ($q) {
                $q->where('name_en', 'like', "%{$this->search}%")->orWhere('name_np', 'like', "%{$this->search}%");
            })
            ->latest()
            ->get();
    }

    #[Title('wards')]
    public function render()
    {
        return view('livewire.admin.wards');
    }
}
