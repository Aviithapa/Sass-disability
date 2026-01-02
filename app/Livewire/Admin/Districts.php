<?php

namespace App\Livewire\Admin;

use App\Models\District;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('livewire.layouts.app')]
class Districts extends Component
{
    use WithPagination;

    #[Url]
    public $search = '';

    #[Url]
    public $perPage = 10;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = ['search', 'perPage'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    #[Computed]
    public function districts()
    {
        return District::where(function ($q) {
                $q->where('name_en', 'like', "%{$this->search}%")->orWhere('name_np', 'like', "%{$this->search}%");
            })
            ->latest()
            ->paginate($this->perPage);
    }

    #[Title('districts')]
    public function render()
    {
        return view('livewire.admin.districts');
    }
}
