<?php

namespace App\Livewire\Disability\Applicants;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Applicant;
use App\Models\Province;
use App\Models\District;
use App\Models\Municipality;
use App\Models\Ward;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('livewire.layouts.app')]
class ApplicantForm extends Component
{
    use WithFileUploads;

    public $editingId = null;
    public $applicant;

    public $full_name_en, $full_name_np, $sex, $age, $phone_number, $dob_eng, $dob_nep, $citizenship_number, $IdNumber, $blood_group;
    public $status = 'pending';
    public $customer_id;

    public $permanentProvinceId, $permanentDistrictId, $permanentMunicipalityId, $permanentWardId, $permanentTole, $permanentStreet;
    public $temporaryProvinceId, $temporaryDistrictId, $temporaryMunicipalityId, $temporaryWardId, $temporaryTole, $temporaryStreet;

    public $guardians = [];
    public $trainings = [];

    public $provinces, $districts, $municipalities, $wards;

    public $photo, $citizenship, $ward_recommendation, $health_report, $video;

    public function mount($editingId = null)
    {
        $this->editingId = $editingId;
        $this->provinces = Province::all();
        $this->districts = District::all();
        $this->municipalities = Municipality::all();
        $this->wards = Ward::all();

        $this->guardians[] = ['name' => '', 'relation' => '', 'phone' => ''];
        $this->trainings[] = ['name' => '', 'year' => ''];

        if ($editingId) {
            $this->applicant = Applicant::with(['addresses', 'guardians', 'trainings'])->findOrFail($editingId);
            $this->loadData();
        }
    }

    public function loadData()
    {
        $a = $this->applicant;
        $this->full_name_en = $a->full_name_en;
        $this->full_name_np = $a->full_name_np;
        $this->sex = $a->sex;
        $this->age = $a->age;
        $this->phone_number = $a->phone_number;
        $this->dob_eng = $a->dob_eng;
        $this->dob_nep = $a->dob_nep;
        $this->citizenship_number = $a->citizenship_number;
        $this->IdNumber = $a->IdNumber;
        $this->blood_group = $a->blood_group;
        $this->status = $a->status;
        $this->customer_id = $a->customer_id;

        // Addresses
        $permanent = $a->permanentAddress()->first();
        if ($permanent) {
            $this->permanentProvinceId = $permanent->province_id;
            $this->permanentDistrictId = $permanent->district_id;
            $this->permanentMunicipalityId = $permanent->municipality_id;
            $this->permanentWardId = $permanent->ward_id;
            $this->permanentTole = $permanent->tole;
            $this->permanentStreet = $permanent->street;
        }

        $temporary = $a->temporaryAddress()->first();
        if ($temporary) {
            $this->temporaryProvinceId = $temporary->province_id;
            $this->temporaryDistrictId = $temporary->district_id;
            $this->temporaryMunicipalityId = $temporary->municipality_id;
            $this->temporaryWardId = $temporary->ward_id;
            $this->temporaryTole = $temporary->tole;
            $this->temporaryStreet = $temporary->street;
        }

        $this->guardians = $a->guardians->toArray();
        $this->trainings = $a->trainings->toArray();
    }

    public function addGuardian()
    {
        $this->guardians[] = ['name' => '', 'relation' => '', 'phone' => ''];
    }

    public function removeGuardian($index)
    {
        unset($this->guardians[$index]);
        $this->guardians = array_values($this->guardians);
    }

    public function addTraining()
    {
        $this->trainings[] = ['name' => '', 'year' => ''];
    }

    public function removeTraining($index)
    {
        unset($this->trainings[$index]);
        $this->trainings = array_values($this->trainings);
    }

    protected function rules()
    {
        return [
            'full_name_en' => 'required|string|max:255',
            'full_name_np' => 'required|string|max:255',
            'sex' => 'required|in:male,female,other',
            'age' => 'required|integer',
            'phone_number' => 'nullable|string|max:20',
            'dob_eng' => 'required|date',
            'dob_nep' => 'required|string|max:20',
            'citizenship_number' => 'nullable|string|max:50',
            'IdNumber' => 'nullable|string|max:50',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'guardians.*.name' => 'nullable|string',
            'guardians.*.relation' => 'nullable|string',
            'guardians.*.phone' => 'nullable|string',
            'trainings.*.name' => 'nullable|string',
            'trainings.*.year' => 'nullable|string',
        ];
    }

    public function save()
    {
        $this->validate();

        if ($this->editingId) {
            $applicant = Applicant::findOrFail($this->editingId);
            $applicant->update($this->getApplicantData());
        } else {
            $applicant = Applicant::create($this->getApplicantData());
        }

        // Addresses
        $this->saveAddresses($applicant);

        // Guardians
        $applicant->guardians()->delete(); // remove old
        foreach ($this->guardians as $guardianData) {
            $applicant->guardians()->create($guardianData);
        }

        // Trainings
        $applicant->trainings()->delete(); // remove old
        foreach ($this->trainings as $trainingData) {
            $applicant->trainings()->create($trainingData);
        }

        // Media
        if ($this->photo) $applicant->addMedia($this->photo)->toMediaCollection('photo');
        if ($this->citizenship) $applicant->addMedia($this->citizenship)->toMediaCollection('citizenship');
        if ($this->ward_recommendation) $applicant->addMedia($this->ward_recommendation)->toMediaCollection('ward_recommendation');
        if ($this->health_report) $applicant->addMedia($this->health_report)->toMediaCollection('health_report');
        if ($this->video) $applicant->addMedia($this->video)->toMediaCollection('video');

        session()->flash('message', 'Applicant saved successfully.');
        return redirect()->route('dashboard.disability.applicants.index');
    }

    protected function getApplicantData()
    {
        return [
            'full_name_en' => $this->full_name_en,
            'full_name_np' => $this->full_name_np,
            'sex' => $this->sex,
            'age' => $this->age,
            'phone_number' => $this->phone_number,
            'dob_eng' => $this->dob_eng,
            'dob_nep' => $this->dob_nep,
            'citizenship_number' => $this->citizenship_number,
            'IdNumber' => $this->IdNumber,
            'blood_group' => $this->blood_group,
            'status' => $this->status,
            'customer_id' => $this->customer_id,
        ];
    }

    protected function saveAddresses($applicant)
    {
        // Permanent
        $applicant->addresses()->updateOrCreate(
            ['type' => 'permanent'],
            [
                'province_id' => $this->permanentProvinceId,
                'district_id' => $this->permanentDistrictId,
                'municipality_id' => $this->permanentMunicipalityId,
                'ward_id' => $this->permanentWardId,
                'tole' => $this->permanentTole,
                'street' => $this->permanentStreet,
            ]
        );

        // Temporary
        $applicant->addresses()->updateOrCreate(
            ['type' => 'temporary'],
            [
                'province_id' => $this->temporaryProvinceId,
                'district_id' => $this->temporaryDistrictId,
                'municipality_id' => $this->temporaryMunicipalityId,
                'ward_id' => $this->temporaryWardId,
                'tole' => $this->temporaryTole,
                'street' => $this->temporaryStreet,
            ]
        );
    }

    #[Computed()]
    public function provinces(){
       return $this->provinces;
    }

    #[Title('disability.group')]
    public function render()
    {
        return view('livewire.disability.applicants.applicant-form', [
            'provinces' => $this->provinces,
            'districts' => District::get(),
            'municipalities' => Municipality::get(),
            'wards' => Ward::get(),
        ]);
    }
}
