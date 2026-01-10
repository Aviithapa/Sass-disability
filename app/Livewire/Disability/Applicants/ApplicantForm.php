<?php

namespace App\Livewire\Disability\Applicants;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Applicant;
use App\Models\Customer;
use App\Models\Province;
use App\Models\District;
use App\Models\Municipality;
use App\Models\Ward;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;

#[Layout('livewire.layouts.app')]
class ApplicantForm extends Component
{
    use WithFileUploads;

    public $editingId = null;
    public $applicant;

    public $full_name_en, $full_name_np, $sex, $age, $phone_number, $dob_eng, $dob_nep, $citizenship_number, $IdNumber, $blood_group, $disability_description, $daily_effected_description, $disability_cause, $material_used, $material_used_description, $already_material_used, $material_used_name, $daily_work_without_other_help, $daily_work_with_other_help, $education_level, $current_work, $citizenship_issue_date;
    public $status = 'pending';
    public $customer_id;

    public $permanentProvinceId, $permanentDistrictId, $permanentMunicipalityId, $permanentWardId, $permanentTole, $permanentStreet;
    public $temporaryProvinceId, $temporaryDistrictId, $temporaryMunicipalityId, $temporaryWardId, $temporaryTole, $temporaryStreet;

    public $guardians = [];
    public $trainings = [];

    public $provinces, $districts, $municipalities, $wards;

    public $photo, $citizenship, $ward_recommendation, $health_report, $video, $full_photo;

    public $customerId;

    #[Computed]
    public function customers()
    {
        return Customer::select('id', 'name')->orderBy('name')->get();
    }

    public function mount($id = null)
    {
        $user = Auth::user();

        $this->editingId = $id;

        if ($user->customer_id) {
            $this->provinces = Province::all()->where('id', $user->customer->province_id);
            $this->districts = District::all()->where('id', $user->customer->district_id);
            $this->municipalities = Municipality::all()->where('id', $user->customer->municipality_id);
            $this->wards = Ward::all()->where('municipality_id', $user->customer->municipality_id);
            $this->permanentProvinceId = $user->customer->province_id;
            $this->permanentDistrictId = $user->customer->district_id;
            $this->permanentMunicipalityId = $user->customer->municipality_id;
            $this->temporaryProvinceId = $user->customer->province_id;
            $this->temporaryDistrictId = $user->customer->district_id;
            $this->temporaryMunicipalityId = $user->customer->municipality_id;
        } else {
            $this->provinces = Province::all();
            $this->districts = District::all();
            $this->municipalities = Municipality::all();
            $this->wards = Ward::all();
        }

        $this->guardians[] = ['name' => '', 'relation' => '', 'phone' => ''];
        $this->trainings[] = ['name' => '', 'year' => ''];

        if ($this->editingId) {
            $this->applicant = Applicant::with(['addresses', 'guardians', 'trainings'])->findOrFail($this->editingId);
            $this->loadData();
        }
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
            'citizenship_issue_date' => 'nullable',

            'IdNumber' => 'nullable|string|max:50',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-,N/A',
            'guardians.*.name' => 'nullable|string',
            'guardians.*.relation' => 'nullable|string',
            'guardians.*.phone' => 'nullable|string',
            'trainings.*.name' => 'nullable|string',
            'trainings.*.year' => 'nullable|string',

            // Disability details
            'disability_description' => 'required|string|min:10|max:2000',
            'daily_effected_description' => 'required|string|min:10|max:2000',
            'disability_cause' => 'required|string|max:255',

            // Assistive materials
            'material_used' => 'required|boolean',
            'material_used_description' => 'nullable|string|max:1000',
            'already_material_used' => 'required|boolean',
            'material_used_name' => 'nullable|string|max:255',

            // Daily activities
            'daily_work_without_other_help' => 'nullable|string|max:1000',
            'daily_work_with_other_help' => 'nullable|string|max:1000',

            // Education & work
            'education_level' => 'required|string|max:255',
            'current_work' => 'nullable|string|max:255',

            // CONDITIONAL VALIDATIONS
            'material_used_description' => 'required_if:material_used,true',
            'material_used_name' => 'required_if:already_material_used,true',

            'photo' => $this->editingId ? 'nullable|image|mimes:jpg,jpeg,png|max:2048' : 'required|image|mimes:jpg,jpeg,png|max:2048',

            'ward_recommendation' => $this->editingId ? 'nullable|mimes:jpg,jpeg,png,pdf|max:4096' : 'required|mimes:jpg,jpeg,png,pdf|max:4096',

            'health_report' => $this->editingId ? 'nullable|mimes:jpg,jpeg,png,pdf|max:4096' : 'required|mimes:jpg,jpeg,png,pdf|max:4096',

            'citizenship' => 'nullable|mimes:jpg,jpeg,png,pdf|max:4096',

            'video' => $this->editingId ? 'nullable|mimetypes:video/mp4,video/avi,video/mpeg|max:20480' : 'nullable|mimetypes:video/mp4,video/avi,video/mpeg|max:20480',

            'full_photo' => $this->editingId ? 'nullable|image|mimes:jpg,jpeg,png|max:2048' : 'required|image|mimes:jpg,jpeg,png|max:2048',
        ];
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
        $this->citizenship_issue_date = $a->citizenship_issue_date;

        $this->IdNumber = $a->IdNumber;
        $this->blood_group = $a->blood_group;
        $this->status = $a->status;
        $this->customer_id = $a->customer_id;
        $this->disability_description = $a->disability_description;
        $this->daily_effected_description = $a->daily_effected_description;
        $this->disability_cause = $a->disability_cause;

        $this->material_used = (bool) $a->material_used;
        $this->material_used_description = $a->material_used_description;

        $this->already_material_used = (bool) $a->already_material_used;
        $this->material_used_name = $a->material_used_name;

        // TEXT fields (no casting)
        $this->daily_work_without_other_help = $a->daily_work_without_other_help;
        $this->daily_work_with_other_help = $a->daily_work_with_other_help;

        $this->education_level = $a->education_level;
        $this->current_work = $a->current_work;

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

        $this->customer_id = $a->customer_id;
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

    public function updatedDobEng($value)
    {
        if ($value) {
            $dob = Carbon::parse($value);
            $this->age = $dob->age;
            $this->dob_nep = engToNep($value);
        }
    }

    public function updatedAge($value)
    {
        if ($value && is_numeric($value)) {
            $this->dob_eng = now()->subYears($value)->format('Y-m-d');

            $this->dob_nep = engToNep($this->dob_eng);
        }
    }

    public function updatedPermanentProvinceId($value)
    {
        if ($value) {
            $this->districts = District::where('province_id', $value)->get();
        }
    }

    public function updatedPermanentDistrictId($value)
    {
        if ($value) {
            $this->municipalities = Municipality::where('district_id', $value)->get();
        }
    }

    public function updatedPermanentMunicipalityId($value)
    {
        if ($value) {
            $this->wards = Ward::where('municipality_id', $value)->get();
        }
    }

    public function updatedTemporaryProvinceId($value)
    {
        if ($value) {
            $this->districts = District::where('province_id', $value)->get();
        }
    }

    public function updatedTemporaryDistrictId($value)
    {
        if ($value) {
            $this->municipalities = Municipality::where('district_id', $value)->get();
        }
    }

    public function updatedTemporaryMunicipalityId($value)
    {
        if ($value) {
            $this->wards = Ward::where('municipality_id', $value)->get();
        }
    }

    public function save()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $applicant = $this->editingId ? Applicant::findOrFail($this->editingId) : new Applicant();

            $applicant->fill($this->getApplicantData())->save();

            $this->saveAddresses($applicant);

            $applicant->guardians()->delete();
            foreach ($this->guardians as $guardianData) {
                $applicant->guardians()->create($guardianData);
            }

            $applicant->trainings()->delete();
            foreach ($this->trainings as $trainingData) {
                $applicant->trainings()->create($trainingData);
            }

            DB::commit();

            $this->syncMedia($applicant);

            $this->dispatch('alert', status: 'success', message: 'Applicant saved successfully.');

            return redirect()->route('dashboard.disability.applicant.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Applicant Save Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            $this->dispatch('alert', status: 'error', message: 'Failed to save applicant. Please try again.');
        }
    }

    protected function syncMedia($applicant)
    {
        $mediaMap = [
            'photo' => 'photo',
            'citizenship' => 'citizenship',
            'ward_recommendation' => 'ward_recommendation',
            'health_report' => 'health_report',
            'video' => 'video',
            'full_photo' => 'full_photo',
        ];

        foreach ($mediaMap as $property => $collection) {
            if ($this->{$property}) {
                $applicant->clearMediaCollection($collection);
                $applicant->addMedia($this->{$property})->toMediaCollection($collection);
            }
        }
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
            'citizenship_issue_date' => $this->citizenship_issue_date,
            'IdNumber' => $this->IdNumber,
            'blood_group' => $this->blood_group,
            'status' => $this->status,
            'customer_id' => $this->customer_id,
            'disability_description' => $this->disability_description,
            'daily_effected_description' => $this->daily_effected_description,
            'disability_cause' => $this->disability_cause,

            'material_used' => (bool) $this->material_used,
            'material_used_description' => $this->material_used_description,

            'already_material_used' => (bool) $this->already_material_used,
            'material_used_name' => $this->material_used_name,

            // TEXT fields (no casting)
            'daily_work_without_other_help' => $this->daily_work_without_other_help,
            'daily_work_with_other_help' => $this->daily_work_with_other_help,

            'education_level' => $this->education_level,
            'current_work' => $this->current_work,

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
            ],
        );

        // Temporary
        $applicant->addresses()->updateOrCreate(
            ['type' => 'temporary'],
            [
                'province_id' => $this->temporaryProvinceId ?? $this->permanentProvinceId,
                'district_id' => $this->temporaryDistrictId ?? $this->permanentDistrictId,
                'municipality_id' => $this->temporaryMunicipalityId ?? $this->permanentMunicipalityId,
                'ward_id' => $this->temporaryWardId ?? $this->permanentWardId,
                'tole' => $this->temporaryTole ?? $this->permanentTole,
                'street' => $this->temporaryStreet ?? $this->permanentStreet,
            ],
        );
    }

    #[Computed]
    public function provinces()
    {
        return $this->provinces;
    }

    #[Title('disability.group')]
    public function render()
    {
        return view('livewire.disability.applicants.applicant-form');
    }
}
