<div class="container-fluid">
    <div class="grid grid-cols-12 gap-6 card-gap">

        {{-- FORM --}}
        <div class="col-span-12 xl:col-span-12">
            <div class="card">
                <div class="card-header">
                    <h5>

                    </h5>
                </div>

                <div class="card-body">
                    <form wire:submit.prevent="save" class="custom-input grid grid-cols-12 gap-4">

                        @role('Super Admin')
                            <div class="col-span-6 sm:col-span-6">
                                <label>Customer <span class="txt-danger">*</span></label>
                                <select id="customer" wire:model.defer="customer_id" class="form-control select2">
                                    <option value="">Select Customer</option>
                                    @foreach ($this->customers as $customer)
                                        <option value="{{ $customer->id }}">
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('customer_id')
                                    <span class="font-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        @endrole

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('full_name_np') }} <span
                                    class="font-danger">*</span></label>
                            <input type="text" wire:model.defer="full_name_np" class="form-control"
                                placeholder="{{ __('full_name_np_placeholder') }}">
                            @error('full_name_np')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('full_name_en') }} <span
                                    class="font-danger">*</span></label>
                            <input type="text" wire:model.defer="full_name_en" class="form-control"
                                placeholder="{{ __('full_name_en_placeholder') }}">
                            @error('full_name_en')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-4 sm:col-span-12">
                            <label class="form-label">{{ __('dob_nep') }} <span class="font-danger">*</span></label>
                            <input type="text" wire:model.live="dob_nep" class="form-control"
                                placeholder="{{ __('dob_nep_placeholder') }}">
                            @error('dob_nep')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Age & DOB --}}
                        <div class="col-span-4 sm:col-span-12">
                            <label class="form-label">{{ __('age') }} <span class="font-danger">*</span></label>
                            <input type="number" wire:model.live="age" class="form-control"
                                placeholder="{{ __('age_placeholder') }}">
                            @error('age')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-4 sm:col-span-12">
                            <label class="form-label">{{ __('dob_eng') }} <span class="font-danger">*</span></label>
                            <input type="date" wire:model.live="dob_eng" class="form-control">
                            @error('dob_eng')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        {{-- Sex --}}
                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('sex') }} <span class="font-danger">*</span></label>
                            <select wire:model.defer="sex" class="form-control">
                                <option value="">{{ __('select_sex') }}</option>
                                <option value="male">{{ __('male') }}</option>
                                <option value="female">{{ __('female') }}</option>
                                <option value="other">{{ __('other') }}</option>
                            </select>
                            @error('sex')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Phone & Citizenship --}}
                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('phone_number') }}</label>
                            <input type="text" wire:model.defer="phone_number" class="form-control"
                                placeholder="{{ __('phone_number_placeholder') }}">
                            @error('phone_number')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('citizenship_number') }}</label>
                            <input type="text" wire:model.defer="citizenship_number" class="form-control"
                                placeholder="{{ __('citizenship_number_placeholder') }}">
                            @error('citizenship_number')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('citizenship_issue_date') }}</label>
                            <input type="text" wire:model.defer="citizenship_issue_date" class="form-control"
                                placeholder="{{ __('citizenship_issue_date') }}">
                            @error('citizenship_issue_date')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('id_number') }}</label>
                            <input type="text" wire:model.defer="IdNumber" class="form-control"
                                placeholder="{{ __('id_number_placeholder') }}">
                            @error('IdNumber')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Blood Group --}}
                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('blood_group') }}</label>
                            <select wire:model.defer="blood_group" class="form-control">
                                <option value="">{{ __('select_blood_group') }}</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="N/A">N/A-</option>
                            </select>
                            @error('blood_group')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Permanent Address --}}
                        <div class="col-span-12">
                            <h5 class="mt-3">{{ __('permanent_address') }}</h5>
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>{{ __('province') }}</label>
                            <select wire:model.live="permanentProvinceId" class="form-control">
                                <option value="">{{ __('select_province') }}</option>
                                @foreach ($provinces as $province)
                                    <option value="{{ $province->id }}">
                                        {{ app()->getLocale() == 'en' ? $province->name_en : $province->name_np }}
                                    </option>
                                @endforeach
                            </select>
                            @error('permanentProvinceId')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>{{ __('district') }}</label>
                            <select wire:model.live="permanentDistrictId" class="form-control">
                                <option value="">{{ __('select_district') }}</option>
                                @foreach ($this->districts as $district)
                                    <option value="{{ $district->id }}">
                                        {{ app()->getLocale() == 'en' ? $district->name_en : $district->name_np }}
                                    </option>
                                @endforeach
                            </select>
                            @error('permanentDistrictId')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>{{ __('municipality') }}</label>
                            <select wire:model.live="permanentMunicipalityId" class="form-control">
                                <option value="">{{ __('select_municipality') }}</option>
                                @foreach ($this->municipalities as $municipality)
                                    <option value="{{ $municipality->id }}">
                                        {{ app()->getLocale() == 'en' ? $municipality->name_en : $municipality->name_np }}

                                    </option>
                                @endforeach
                            </select>
                            @error('permanentMunicipalityId')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>{{ __('ward') }}</label>
                            <select wire:model.live="permanentWardId" class="form-control">
                                <option value="">{{ __('select_ward') }}</option>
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
                            <label>{{ __('tole') }}</label>
                            <input type="text" wire:model.defer="permanentTole" class="form-control">
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label>{{ __('street') }}</label>
                            <input type="text" wire:model.defer="permanentStreet" class="form-control">
                        </div>

                        {{-- Temporary Address --}}
                        <div class="col-span-12">
                            <h5 class="mt-3">{{ __('temporary_address') }}</h5>
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>{{ __('province') }}</label>
                            <select wire:model.live="temporaryProvinceId" class="form-control">
                                <option value="">{{ __('select_province') }}</option>
                                @foreach ($this->provinces as $province)
                                    <option value="{{ $province->id }}">
                                        {{ app()->getLocale() == 'en' ? $province->name_en : $province->name_np }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>{{ __('district') }}</label>
                            <select wire:model.live="temporaryDistrictId" class="form-control">
                                <option value="">{{ __('select_district') }}</option>
                                @foreach ($this->districts as $district)
                                    <option value="{{ $district->id }}">
                                        {{ app()->getLocale() == 'en' ? $district->name_en : $district->name_np }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>{{ __('municipality') }}</label>
                            <select wire:model.live="temporaryMunicipalityId" class="form-control">
                                <option value="">{{ __('select_municipality') }}</option>
                                @foreach ($this->municipalities as $municipality)
                                    <option value="{{ $municipality->id }}">
                                        {{ app()->getLocale() == 'en' ? $municipality->name_en : $municipality->name_np }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-3 sm:col-span-12">
                            <label>{{ __('ward') }}</label>
                            <select wire:model.live="temporaryWardId" class="form-control">
                                <option value="">{{ __('select_ward') }}</option>
                                @foreach ($this->wards as $ward)
                                    <option value="{{ $ward->id }}">{{ $ward->ward_number }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label>{{ __('tole') }}</label>
                            <input type="text" wire:model.defer="temporaryTole" class="form-control">
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label>{{ __('street') }}</label>
                            <input type="text" wire:model.defer="temporaryStreet" class="form-control">
                        </div>

                        {{-- Guardians --}}
                        <div class="col-span-12">
                            <h5 class="mt-3">{{ __('guardians') }}</h5>
                            @foreach ($guardians as $index => $guardian)
                                <div class="grid grid-cols-12 gap-2 mb-2">
                                    <div class="col-span-4">
                                        <input type="text" wire:model.defer="guardians.{{ $index }}.name"
                                            placeholder="{{ __('guardian_name') }}" class="form-control">
                                    </div>
                                    <div class="col-span-4">
                                        <input type="text"
                                            wire:model.defer="guardians.{{ $index }}.relation"
                                            placeholder="{{ __('guardian_relation') }}" class="form-control">
                                    </div>
                                    <div class="col-span-3">
                                        <input type="text" wire:model.defer="guardians.{{ $index }}.phone"
                                            placeholder="{{ __('guardian_phone') }}" class="form-control">
                                    </div>
                                    <div class="col-span-1">
                                        <button type="button" wire:click="removeGuardian({{ $index }})"
                                            class="btn btn-danger">X</button>
                                    </div>
                                </div>
                            @endforeach
                            <button type="button" wire:click="addGuardian"
                                class="btn btn-success text-white  mb-3">{{ __('add_guardian') }}</button>
                        </div>

                        {{-- Disability Details --}}
                        <div class="col-span-12">
                            <h5 class="mt-4">{{ __('disability_daily_life') }}</h5>
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('disability_description') }} <span
                                    class="font-danger">*</span></label>
                            <textarea wire:model.defer="disability_description" class="form-control" rows="3"
                                placeholder="{{ __('disability_description_placeholder') }}"></textarea>
                            @error('disability_description')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('disability_impact') }} <span
                                    class="font-danger">*</span></label>
                            <textarea wire:model.defer="daily_effected_description" class="form-control" rows="3"
                                placeholder="{{ __('disability_impact_placeholder') }}"></textarea>
                            @error('daily_effected_description')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('disability_cause') }} <span
                                    class="font-danger">*</span></label>
                            <input type="text" wire:model.defer="disability_cause" class="form-control"
                                placeholder="{{ __('disability_cause_placeholder') }}">
                            @error('disability_cause')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Assistive Materials --}}
                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('using_assistive_materials') }} <span
                                    class="font-danger">*</span></label>
                            <select wire:model.live="material_used" class="form-control">
                                <option value="">{{ __('select') }}</option>
                                <option value="1">{{ __('yes') }}</option>
                                <option value="0">{{ __('no') }}</option>
                            </select>
                            @error('material_used')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        @if ($material_used)
                            <div class="col-span-12">
                                <label class="form-label">{{ __('assistive_material_description') }}</label>
                                <textarea wire:model.defer="material_used_description" class="form-control" rows="2"
                                    placeholder="{{ __('assistive_material_description_placeholder') }}"></textarea>
                                @error('material_used_description')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        @endif

                        {{-- Already Provided Materials --}}
                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('already_received_materials') }}</label>
                            <select wire:model.live="already_material_used" class="form-control">
                                <option value="">{{ __('select') }}</option>
                                <option value="1">{{ __('yes') }}</option>
                                <option value="0">{{ __('no') }}</option>
                            </select>
                            @error('already_material_used')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        @if ($already_material_used)
                            <div class="col-span-6 sm:col-span-12">
                                <label class="form-label">{{ __('material_name') }}</label>
                                <input type="text" wire:model.defer="material_used_name" class="form-control"
                                    placeholder="{{ __('material_name_placeholder') }}">
                                @error('material_used_name')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        @endif

                        {{-- Daily Work Capability --}}
                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('daily_work_without_help') }}</label>
                            <textarea wire:model.defer="daily_work_without_other_help" class="form-control" rows="2"
                                placeholder="{{ __('daily_work_without_help_placeholder') }}"></textarea>
                            @error('daily_work_without_other_help')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('daily_work_with_help') }}</label>
                            <textarea wire:model.defer="daily_work_with_other_help" class="form-control" rows="2"
                                placeholder="{{ __('daily_work_with_help_placeholder') }}"></textarea>
                            @error('daily_work_with_other_help')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Education & Work --}}
                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('education_level') }} <span
                                    class="font-danger">*</span></label>
                            <select wire:model.defer="education_level" class="form-control">
                                <option value="">{{ __('select_education_level') }}</option>
                                <option value="none">{{ __('none') }}</option>
                                <option value="primary">{{ __('primary') }}</option>
                                <option value="secondary">{{ __('secondary') }}</option>
                                <option value="higher_secondary">{{ __('higher_secondary') }}</option>
                                <option value="bachelor">{{ __('bachelor') }}</option>
                                <option value="master">{{ __('master') }}</option>
                                <option value="other">{{ __('other') }}</option>
                            </select>
                            @error('education_level')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label class="form-label">{{ __('current_work') }}</label>
                            <input type="text" wire:model.defer="current_work" class="form-control"
                                placeholder="{{ __('current_work_placeholder') }}">
                            @error('current_work')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Trainings --}}
                        <div class="col-span-12">
                            <h5 class="mt-3">{{ __('trainings') }}</h5>
                            @foreach ($trainings as $index => $training)
                                <div class="grid grid-cols-12 gap-2 mb-2">
                                    <div class="col-span-6">
                                        <input type="text" wire:model.defer="trainings.{{ $index }}.name"
                                            placeholder="{{ __('training_name') }}" class="form-control">
                                    </div>
                                    <div class="col-span-5">
                                        <input type="text" wire:model.defer="trainings.{{ $index }}.year"
                                            placeholder="{{ __('training_year') }}" class="form-control">
                                    </div>
                                    <div class="col-span-1">
                                        <button type="button" wire:click="removeTraining({{ $index }})"
                                            class="btn btn-danger">X</button>
                                    </div>
                                </div>
                            @endforeach
                            <button type="button" wire:click="addTraining"
                                class="btn btn-success text-white mb-3">{{ __('add_training') }}</button>
                        </div>

                        {{-- Media --}}
                        <div class="col-span-12 grid grid-cols-12 gap-2 mb-3">
                            <div class="col-span-4">
                                <label>{{ __('photo') }} <span class="font-danger">*</span></label>
                                @if ($editingId && $applicant && $applicant->getFirstMediaUrl('photo'))
                                    <div class="mb-2">
                                        <img src="{{ $applicant->getFirstMediaUrl('photo') }}" alt="Photo"
                                            class="w-32 h-32 object-cover rounded">
                                    </div>
                                @endif
                                <input type="file" wire:model="photo" class="form-control" accept="image/*">
                                @error('photo')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-span-4">
                                <label>{{ __('citizenship') }}</label>
                                @if ($editingId && $applicant && $applicant->getFirstMedia('citizenship'))
                                    <div class="mb-2">
                                        @php
                                            $citizenship = $applicant->getFirstMedia('citizenship');
                                            $ext = strtolower(pathinfo($citizenship->file_name, PATHINFO_EXTENSION));
                                        @endphp

                                        @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                            <img src="{{ $citizenship->getUrl() }}" alt="Citizenship"
                                                class="w-32 h-32 object-cover rounded">
                                        @else
                                            <a href="{{ $citizenship->getUrl() }}" target="_blank"
                                                class="text-blue-600 underline">
                                                View Citizenship Document
                                            </a>
                                        @endif
                                    </div>
                                @endif
                                <input type="file" wire:model="citizenship" class="form-control"
                                    accept="image/*,application/pdf">
                                @error('citizenship')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-span-4">
                                <label>{{ __('ward_recommendation') }} <span class="font-danger">*</span></label>
                                @if ($editingId && $applicant && $applicant->getFirstMedia('ward_recommendation'))
                                    <div class="mb-2">
                                        @php
                                            $wardFile = $applicant->getFirstMedia('ward_recommendation');
                                            $ext = strtolower(pathinfo($wardFile->file_name, PATHINFO_EXTENSION));
                                        @endphp

                                        @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                            <img src="{{ $wardFile->getUrl() }}" alt="Ward Recommendation"
                                                class="w-32 h-32 object-cover rounded">
                                        @else
                                            <a href="{{ $wardFile->getUrl() }}" target="_blank"
                                                class="text-blue-600 underline">
                                                View Ward Recommendation Document
                                            </a>
                                        @endif
                                    </div>
                                @endif
                                <input type="file" wire:model="ward_recommendation" class="form-control"
                                    accept="image/*,application/pdf">
                                @error('ward_recommendation')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-span-4">
                                <label>{{ __('health_report') }} <span class="font-danger">*</span></label>
                                @if ($editingId && $applicant && $applicant->getFirstMedia('health_report'))
                                    <div class="mb-2">
                                        @php
                                            $healthFile = $applicant->getFirstMedia('health_report');
                                            $ext = strtolower(pathinfo($healthFile->file_name, PATHINFO_EXTENSION));
                                        @endphp

                                        @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                            <img src="{{ $healthFile->getUrl() }}" alt="Health Report"
                                                class="w-32 h-32 object-cover rounded">
                                        @else
                                            <a href="{{ $healthFile->getUrl() }}" target="_blank"
                                                class="text-blue-600 underline">
                                                View Health Report Document
                                            </a>
                                        @endif
                                    </div>
                                @endif
                                <input type="file" wire:model="health_report" class="form-control"
                                    accept="image/*,application/pdf">
                                @error('health_report')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-span-4">
                                <label>{{ __('video') }}</label>
                                @if ($editingId && $applicant && $applicant->getFirstMedia('video'))
                                    <div class="mb-2">
                                        <video width="250" controls>
                                            <source src="{{ $applicant->getFirstMedia('video')->getUrl() }}"
                                                type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                @endif
                                <input type="file" wire:model="video" class="form-control" accept="video/*">
                                @error('video')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-span-4">
                                <label>{{ __('full_photo') }} <span class="font-danger">*</span></label>
                                @if ($editingId && $applicant && $applicant->getFirstMediaUrl('full_photo'))
                                    <div class="mb-2">
                                        <img src="{{ $applicant->getFirstMediaUrl('full_photo') }}" alt="full_photo"
                                            class="w-32 h-32 object-cover rounded">
                                    </div>
                                @endif
                                <input type="file" wire:model="full_photo" class="form-control" accept="image/*">
                                @error('full_photo')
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
