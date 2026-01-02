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
class Group extends Component
{
    use WithPagination;

    public $search = '';

    public $editingId = null;
    public $name_nepali;
    public $name_english;
    public $points;
    public $color;
    public $severity_name_nepali;
    public $severity_name_english;

    protected $queryString = ['search', 'language'];

    protected function rules()
    {
        return [
            'name_nepali' => 'required|string|max:255',
            'name_english' => 'required|string|max:255',
            'points' => 'required|string|min:0|max:100',
            'color' => 'required|string|max:20',
            'severity_name_nepali' => 'required|string|max:255',
            'severity_name_english' => 'required|string|max:255',
        ];
    }

    protected $messages = [
        'name_nepali.required' => 'required_field',
        'name_english.required' => 'required_field',
        'points.integer' => 'invalid_number',
        'points.min' => 'invalid_number',
        'points.max' => 'invalid_number',
        'severity_name_nepali' => 'required_field',
        'severity_name_english' => 'required_field',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    #[Computed]
    public function severities()
    {
        return DisabilityType::severity()
            ->where(function ($q) {
                $q->where('name_nepali', 'like', "%{$this->search}%")->orWhere('name_english', 'like', "%{$this->search}%");
            })
            ->latest()
            ->get();
    }

    #[Title('disability.group')]
    public function render()
    {
        return view('livewire.disability.group');
    }

    public function store()
    {
        $this->validate();

        DisabilityType::create([
            'name_nepali' => $this->name_nepali,
            'name_english' => $this->name_english,
            'severity_name_nepali' => $this->severity_name_nepali,
            'severity_name_english' => $this->severity_name_english,
            'points' => $this->points,
            'color' => $this->color,
            'type' => DisabilityTypeEnum::SEVERITY_OF_DISABILITY,
        ]);

        $this->resetForm();
    }

    public function edit($id)
    {
        $severity = DisabilityType::findOrFail($id);

        $this->editingId = $severity->id;
        $this->name_nepali = $severity->name_nepali;
        $this->name_english = $severity->name_english;
        $this->severity_name_nepali = $severity->severity_name_nepali;
        $this->severity_name_english = $severity->severity_name_english;
        $this->points = $severity->points;
        $this->color = $severity->color;
    }

    public function update()
    {
        $this->validate();

        DisabilityType::findOrFail($this->editingId)->update([
            'name_nepali' => $this->name_nepali,
            'name_english' => $this->name_english,
            'severity_name_nepali' => $this->severity_name_nepali,
            'severity_name_english' => $this->severity_name_english,
            'points' => $this->points,
            'color' => $this->color,
        ]);

        $this->resetForm();
    }

    public function delete($id)
    {
        DisabilityType::findOrFail($id)->delete();
    }

    private function resetForm()
    {
        $this->reset(['editingId', 'name_nepali', 'name_english', 'points', 'color', 'severity_name_nepali', 'severity_name_english']);
    }
}
