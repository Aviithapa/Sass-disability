<?php

namespace App\Livewire\Disability;

use App\Enums\DisabilityTypeEnum;
use App\Models\DisabilityType;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('livewire.layouts.app')]
class Type extends Component
{
    use WithPagination;

    public $search = '';

    public $editingId = null;
    public $name_nepali;
    public $name_english;
    public $points;
    public $parentId;



    protected $queryString = ['search', 'language'];

    protected function rules()
    {
        return [
            'name_nepali' => 'required|string|max:255',
            'name_english' => 'required|string|max:255',
            'points' => 'required|string',
            'parentId' => 'nullable|exists:disability_types,id'
        ];
    }

    protected $messages = [
        'name_nepali.required' => 'required_field',
        'name_english.required' => 'required_field',
        'points' => 'required_field',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    #[Computed]
    public function severities()
    {
        return DisabilityType::nature()
            ->where(function ($q) {
                $q->where('name_nepali', 'like', "%{$this->search}%")->orWhere('name_english', 'like', "%{$this->search}%");
            })
            ->latest()
            ->get();
    }


    #[Title('disability.type')]
    public function render()
    {
        return view('livewire.disability.type');
    }

    public function store()
    {
        $this->validate();

        DisabilityType::create([
            'name_nepali' => $this->name_nepali,
            'name_english' => $this->name_english,
            'points' => $this->points,
            'type' => DisabilityTypeEnum::NATURE_OF_DISABILITY,
            'parent_disability_type_id' => $this->parentId
        ]);

        $this->resetForm();
    }

    public function edit($id)
    {
        $severity = DisabilityType::findOrFail($id);

        $this->editingId = $severity->id;
        $this->name_nepali = $severity->name_nepali;
        $this->name_english = $severity->name_english;
        $this->points = $severity->points;
        $this->parentId = $severity->parent_disability_type_id;
    }

    public function update()
    {
        $this->validate();

        DisabilityType::findOrFail($this->editingId)->update([
            'name_nepali' => $this->name_nepali,
            'name_english' => $this->name_english,
            'points' => $this->points,
            'parent_disability_type_id' => $this->parentId
        ]);

        $this->resetForm();
    }

    public function delete($id)
    {
        DisabilityType::findOrFail($id)->delete();
    }

    private function resetForm()
    {
        $this->reset(['editingId', 'name_nepali', 'name_english', 'points', 'parentId']);
    }
}
