<div class="container-fluid">
    <div class="grid grid-cols-12 gap-6 card-gap">

        {{-- FORM --}}
        <div class="col-span-12 xl:col-span-12">
            <div class="card">
                <div class="card-header">
                    <h5>
                        {{ $editingId ? __('edit_severity') : __('add_severity') }}
                    </h5>
                </div>

                <div class="card-body">
                    <form wire:submit.prevent="save" class="custom-input grid grid-cols-12 gap-4">

                        {{-- Applicant Names --}}
                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Full Name (Nepali)</label>
                            <input type="text" wire:model.defer="full_name_np" class="form-control">
                            @error('full_name_np')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Full Name (English)</label>
                            <input type="text" wire:model.defer="full_name_en" class="form-control">
                            @error('full_name_en')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="col-span-4 sm:col-span-12">
                            <label class="form-label">Age</label>
                            <input type="number" wire:model.live="age" class="form-control">
                            @error('age')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- DOB & Citizenship --}}
                        <div class="col-span-4 sm:col-span-12">
                            <label class="form-label">DOB (Eng)</label>
                            <input type="date" wire:model.live="dob_eng" class="form-control">
                            @error('dob_eng')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-4 sm:col-span-12">
                            <label class="form-label">DOB (Nepali)</label>
                            <input type="text" wire:model.live="dob_nep" class="form-control">
                            @error('dob_nep')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Sex, Age, Phone --}}
                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Sex</label>
                            <select wire:model.defer="sex" class="form-control">
                                <option value="">Select Sex</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                            @error('sex')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Phone Number</label>
                            <input type="text" wire:model.defer="phone_number" class="form-control">
                            @error('phone_number')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Citizenship Number</label>
                            <input type="text" wire:model.defer="citizenship_number" class="form-control">
                            @error('citizenship_number')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">ID Number</label>
                            <input type="text" wire:model.defer="IdNumber" class="form-control">
                            @error('IdNumber')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Blood Group</label>
                            <select wire:model.defer="blood_group" class="form-control">
                                <option value="">Select Blood Group</option>
                                <option>A+</option>
                                <option>A-</option>
                                <option>B+</option>
                                <option>B-</option>
                                <option>O+</option>
                                <option>O-</option>
                                <option>AB+</option>
                                <option>AB-</option>
                            </select>
                            @error('blood_group')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Permanent Address --}}
                        <div class="col-span-12">
                            <h5 class="mt-3">Permanent Address</h5>
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>Province</label>
                            <select wire:model.live="permanentProvinceId" class="form-control">
                                <option value="">Select Province</option>
                                @foreach ($provinces as $province)
                                    <option value="{{ $province->id }}">{{ $province->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            @error('permanentProvinceId')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>District</label>
                            <select wire:model.live="permanentDistrictId" class="form-control">
                                <option value="">Select District</option>
                                @foreach ($this->districts as $district)
                                    <option value="{{ $district->id }}">{{ $district->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            @error('permanentDistrictId')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>Municipality</label>
                            <select wire:model.live="permanentMunicipalityId" class="form-control">
                                <option value="">Select Municipality</option>
                                @foreach ($this->municipalities as $municipality)
                                    <option value="{{ $municipality->id }}">
                                        {{ $municipality->name_en }}</option>
                                @endforeach
                            </select>
                            @error('permanentMunicipalityId')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>Ward</label>
                            <select wire:model.live="permanentWardId" class="form-control">
                                <option value="">Select Ward</option>
                                @foreach ($this->wards as $ward)
                                    <option value="{{ $ward->id }}">{{ $ward->ward_number }}
                                    </option>
                                @endforeach
                            </select>
                            @error('permanentWardId')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label>Tole</label>
                            <input type="text" wire:model.defer="permanentTole" class="form-control">
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label>Street</label>
                            <input type="text" wire:model.defer="permanentStreet" class="form-control">
                        </div>

                        {{-- Temporary Address --}}
                        <div class="col-span-12">
                            <h5 class="mt-3">Temporary Address</h5>
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>Province</label>
                            <select wire:model.live="temporaryProvinceId" class="form-control">
                                <option value="">Select Province</option>
                                @foreach ($this->provinces as $province)
                                    <option value="{{ $province->id }}">{{ $province->name_en }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>District</label>
                            <select wire:model.live="temporaryDistrictId" class="form-control">
                                <option value="">Select District</option>
                                @foreach ($this->districts as $district)
                                    <option value="{{ $district->id }}">{{ $district->name_en }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>Municipality</label>
                            <select wire:model.live="temporaryMunicipalityId" class="form-control">
                                <option value="">Select Municipality</option>
                                @foreach ($this->municipalities as $municipality)
                                    <option value="{{ $municipality->id }}">
                                        {{ $municipality->name_en }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>Ward</label>
                            <select wire:model.live="temporaryWardId" class="form-control">
                                <option value="">Select Ward</option>
                                @foreach ($this->wards as $ward)
                                    <option value="{{ $ward->id }}">{{ $ward->ward_number }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label>Tole</label>
                            <input type="text" wire:model.defer="temporaryTole" class="form-control">
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label>Street</label>
                            <input type="text" wire:model.defer="temporaryStreet" class="form-control">
                        </div>

                        {{-- Guardians --}}
                        <div class="col-span-12">
                            <h5 class="mt-3">Guardians</h5>
                            @foreach ($guardians as $index => $guardian)
                                <div class="grid grid-cols-12 gap-2 mb-2">
                                    <div class="col-span-4">
                                        <input type="text" wire:model.defer="guardians.{{ $index }}.name"
                                            placeholder="Name" class="form-control">
                                    </div>
                                    <div class="col-span-4">
                                        <input type="text"
                                            wire:model.defer="guardians.{{ $index }}.relation"
                                            placeholder="Relation" class="form-control">
                                    </div>
                                    <div class="col-span-3">
                                        <input type="text" wire:model.defer="guardians.{{ $index }}.phone"
                                            placeholder="Phone" class="form-control">
                                    </div>
                                    <div class="col-span-1">
                                        <button type="button" wire:click="removeGuardian({{ $index }})"
                                            class="btn btn-danger">X</button>
                                    </div>
                                </div>
                            @endforeach
                            <button type="button" wire:click="addGuardian" class="btn btn-secondary mb-3">Add
                                Guardian</button>
                        </div>

                        {{-- Disability Details --}}
                        <div class="col-span-12">
                            <h5 class="mt-4">Disability & Daily Life Details</h5>
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Disability Description</label>
                            <textarea wire:model.defer="disability_description" class="form-control" rows="3"
                                placeholder="Describe the disability in detail"></textarea>
                            @error('disability_description')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">How Disability Affects Daily Life</label>
                            <textarea wire:model.defer="daily_effected_description" class="form-control" rows="3"
                                placeholder="Describe daily life impact"></textarea>
                            @error('daily_effected_description')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Cause of Disability</label>
                            <input type="text" wire:model.defer="disability_cause" class="form-control"
                                placeholder="Birth, accident, illness, etc.">
                            @error('disability_cause')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Assistive Materials --}}
                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Using Assistive Materials?</label>
                            <select wire:model.live="material_used" class="form-control">
                                <option value="">Select</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                            @error('material_used')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        @if ($material_used)
                            <div class="col-span-12">
                                <label class="form-label">Assistive Material Description</label>
                                <textarea wire:model.defer="material_used_description" class="form-control" rows="2"
                                    placeholder="Describe materials used"></textarea>
                                @error('material_used_description')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        @endif

                        {{-- Already Provided Materials --}}
                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Already Received Assistive Materials?</label>
                            <select wire:model.live="already_material_used" class="form-control">
                                <option value="">Select</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                            @error('already_material_used')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        @if ($already_material_used)
                            <div class="col-span-6 sm:col-span-12">
                                <label class="form-label">Material Name</label>
                                <input type="text" wire:model.defer="material_used_name" class="form-control"
                                    placeholder="Wheelchair, crutches, hearing aid, etc.">
                                @error('material_used_name')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        @endif

                        {{-- Daily Work Capability --}}
                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Daily Work Without Other’s Help</label>
                            <textarea wire:model.defer="daily_work_without_other_help" class="form-control" rows="2"
                                placeholder="Describe what can be done independently"></textarea>
                            @error('daily_work_without_other_help')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Daily Work With Other’s Help</label>
                            <textarea wire:model.defer="daily_work_with_other_help" class="form-control" rows="2"
                                placeholder="Describe what requires assistance"></textarea>
                            @error('daily_work_with_other_help')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Education & Work --}}
                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Education Level</label>
                            <select wire:model.defer="education_level" class="form-control">
                                <option value="">Select Education Level</option>
                                <option value="none">None</option>
                                <option value="primary">Primary</option>
                                <option value="secondary">Secondary</option>
                                <option value="higher_secondary">Higher Secondary</option>
                                <option value="bachelor">Bachelor</option>
                                <option value="master">Master</option>
                                <option value="other">Other</option>
                            </select>
                            @error('education_level')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">Current Work</label>
                            <input type="text" wire:model.defer="current_work" class="form-control"
                                placeholder="Current occupation (if any)">
                            @error('current_work')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        {{-- Trainings --}}
                        <div class="col-span-12">
                            <h5 class="mt-3">Trainings</h5>
                            @foreach ($trainings as $index => $training)
                                <div class="grid grid-cols-12 gap-2 mb-2">
                                    <div class="col-span-6">
                                        <input type="text" wire:model.defer="trainings.{{ $index }}.name"
                                            placeholder="Training Name" class="form-control">
                                    </div>
                                    <div class="col-span-5">
                                        <input type="text" wire:model.defer="trainings.{{ $index }}.year"
                                            placeholder="Year" class="form-control">
                                    </div>
                                    <div class="col-span-1">
                                        <button type="button" wire:click="removeTraining({{ $index }})"
                                            class="btn btn-danger">X</button>
                                    </div>
                                </div>
                            @endforeach
                            <button type="button" wire:click="addTraining" class="btn btn-secondary mb-3">Add
                                Training</button>
                        </div>

                        {{-- Media --}}
                        <div class="col-span-12 grid grid-cols-12 gap-2 mb-3">
                            <div class="col-span-4">
                                <label>Photo</label>
                                <input type="file" wire:model="photo" class="form-control" accept="image/*">
                                @error('photo')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-span-4">
                                <label>Citizenship</label>
                                <input type="file" wire:model="citizenship" class="form-control"
                                    accept="image/*,application/pdf">
                                @error('citizenship')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-span-4">
                                <label>Ward Recommendation</label>
                                <input type="file" wire:model="ward_recommendation" class="form-control"
                                    accept="image/*,application/pdf">
                                @error('ward_recommendation')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-span-4">
                                <label>Health Report</label>
                                <input type="file" wire:model="health_report" class="form-control"
                                    accept="image/*,application/pdf">
                                @error('health_report')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-span-4">
                                <label>Video</label>
                                <input type="file" wire:model="video" class="form-control" accept="video/*">
                                @error('video')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="col-span-12">
                            <button
                                class="btn btn-primary text-white w-full">{{ $editingId ? 'Update' : 'Save' }}</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>


    </div>
</div>
