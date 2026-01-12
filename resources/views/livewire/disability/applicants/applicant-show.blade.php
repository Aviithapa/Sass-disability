<div class="container job-details-wrapper">
    <div class="grid grid-cols-12 gap-3">
        <div class="col-span-9 xl:col-span-12 xl-80 box-col-12">
            <div class="card">
                <div class="job-search">
                    <div class="card-body">
                        <div class="job-flex"><img class="img-40 max-w-full h-auto m-r-20"
                                src="{{ $this->applicant->getFirstMediaUrl('photo') }}" alt="">
                            <div class="grow">
                                <h6 class="[@media(max-width:575px)]:text-center"><a
                                        href="#">{{ $applicant->full_name_en }}</a><span class="pull-right"><a
                                            class="hover:text-white text-white btn btn-primary"
                                            href="#">Apply</a></span></h6>
                                <p class="!mt-0 [@media(max-width:575px)]:text-center">
                                    {{ $applicant->full_name_np }}<span class="ps-1"><i
                                            class="fa-solid fa-star font-warning"></i><i
                                            class="fa-solid fa-star font-warning"></i><i
                                            class="fa-solid fa-star font-warning"></i><i
                                            class="fa-solid fa-star font-warning"></i><i
                                            class="fa-solid fa-star font-warning"></i></span></p>
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-3">

                            <!-- Left Column -->
                            <div class="col-span-6">
                                <div class="categories">
                                    <div class="learning-header"><span class="font-semibold">
                                            {{ __('personal_details') }}</span>
                                    </div>
                                    <ul>
                                        <li>
                                            <a href="#!">{{ __('full_name_en') }}</a>
                                            <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->full_name_en ?? 'N/A' }}</span>
                                        </li>

                                        <li>
                                            <a href="#!">{{ __('full_name_np') }}</a>
                                            <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->full_name_np ?? 'N/A' }}</span>
                                        </li>

                                        <li>
                                            <a href="#!">{{ __('srn') }}:</a>
                                            <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->card_number ?? 'N/A' }}</span>
                                        </li>

                                        <li>
                                            <a href="#!">{{ __('sex') }}:</a>
                                            <span
                                                class="badge badge-primary pull-right text-white">{{ ucfirst($applicant->sex ?? 'N/A') }}</span>
                                        </li>

                                        <li>
                                            <a href="#!">{{ __('age') }}:</a>
                                            <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->age ?? 'N/A' }}</span>
                                        </li>

                                        <li>
                                            <a href="#!">{{ __('dob_ad') }}:</a>
                                            <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->dob_eng ?? 'N/A' }}</span>
                                        </li>

                                        <li>
                                            <a href="#!">{{ __('dob_bs') }} :</a>
                                            <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->dob_nep ?? 'N/A' }}</span>
                                        </li>

                                        <li>
                                            <a href="#!">{{ __('citizenship_number') }}:</a>
                                            <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->citizenship_number ?? 'N/A' }}</span>
                                        </li>

                                        <li>
                                            <a href="#!">{{ __('id_number') }}:</a>
                                            <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->IdNumber ?? 'N/A' }}</span>
                                        </li>

                                        <li>
                                            <a href="#!">{{ __('blood_group') }}:</a>
                                            <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->blood_group ?? 'N/A' }}</span>
                                        </li>
                                    </ul>

                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-span-6">
                                <div class="categories">
                                    <div class="learning-header"><span
                                            class="font-semibold">{{ __('disability.details') }}</span>
                                    </div>
                                    <ul>
                                        <li><a href="#!">{{ __('disability.type') }}:</a> <span
                                                class="badge badge-primary pull-right text-white">{{ app()->getLocale() === 'en' ? $applicant->disabilityType?->name_english : $applicant->disabilityType?->name_nepali }}</span>
                                        </li>

                                        <li><a href="#!">{{ __('incapacitated_base') }}:</a> <span
                                                class="badge badge-primary pull-right text-white">{{ app()->getLocale() === 'en' ? $applicant->incapacitatedBaseDisabilityType?->name_english : $applicant->incapacitatedBaseDisabilityType?->name_nepali }}</span>
                                        </li>

                                        <li><a href="#!">{{ __('disability_cause') }}:</a> <span
                                                class="badge badge-primary pull-right text-white">{{ is_array($applicant->disability_cause) ? implode(', ', $applicant->disability_cause) : $applicant->disability_cause }}</span>
                                        </li>

                                        <li><a href="#!">{{ __('disability_description') }}:</a> <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->disability_description }}</span>
                                        </li>

                                        <li><a href="#!">{{ __('daily_work_without_help') }}:</a> <span
                                                class="badge badge-primary pull-right text-white">{{ is_array($applicant->daily_work_without_other_help) ? implode(', ', $applicant->daily_work_without_other_help) : $applicant->daily_work_without_other_help }}</span>
                                        </li>

                                        <li><a href="#!">{{ __('daily_work_with_help') }}:</a> <span
                                                class="badge badge-primary pull-right text-white">{{ is_array($applicant->daily_work_with_other_help) ? implode(', ', $applicant->daily_work_with_other_help) : $applicant->daily_work_with_other_help }}</span>
                                        </li>

                                        <li><a href="#!">{{ __('material_used') }}:</a> <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->material_used }}</span>
                                        </li>

                                        <li><a href="#!">{{ __('material_description') }}:</a> <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->material_used_description }}</span>
                                        </li>

                                        <li><a href="#!">{{ __('already_material_used') }}:</a> <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->already_material_used }}</span>
                                        </li>

                                        <li><a href="#!">{{ __('material_used_name') }}:</a> <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->material_used_name }}</span>
                                        </li>

                                        <li><a href="#!">{{ __('education_level') }}:</a> <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->education_level }}</span>
                                        </li>

                                        <li><a href="#!">{{ __('current_work') }}:</a> <span
                                                class="badge badge-primary pull-right text-white">{{ $applicant->current_work }}</span>
                                        </li>


                                    </ul>
                                </div>
                            </div>

                            <div class="col-span-12">

                                <div class="categories">
                                    <div class="learning-header"><span class="font-semibold">{{ __('address') }}</span>
                                    </div>
                                    <ul>
                                        @foreach ($applicant->addresses as $address)
                                            <li><a href="#!">{{ ucfirst($address->type) }}
                                                    {{ __('address') }}:</a>
                                                <span class="badge badge-primary pull-right text-white">
                                                    @if (app()->getLocale() === 'en')
                                                        {{ $address->street }}, {{ $address->ward->ward_number }},
                                                        {{ $address->municipality->name_en }},
                                                        {{ $address->district->name_en }},
                                                        {{ $address->province->name_en }}
                                                    @else
                                                        {{ $address->street }}, {{ $address->ward->ward_number }},
                                                        {{ $address->municipality->name_np }},
                                                        {{ $address->district->name_np }},
                                                        {{ $address->province->name_np }}
                                                    @endif
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            <div class="col-span-12">
                                <div class="categories">
                                    <div class="learning-header"><span class="font-semibold">Guardian Information</span>
                                    </div>
                                    <ul>
                                        @foreach ($applicant->guardians as $guardian)
                                            <li><a href="#!">Guardian:</a>
                                                <span class="badge badge-primary pull-right text-white">
                                                    {{ $guardian->name }} - {{ $guardian->relation }}
                                                    {{ $guardian->phone }}
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            <div class="col-span-12">
                                <div class="categories">
                                    <div class="learning-header"><span class="font-semibold">Training Details</span>
                                    </div>
                                    <ul>
                                        @foreach ($applicant->trainings as $training)
                                            <li><a href="#!">{{ $training->name ?? 'N/A' }}</a>
                                                <span
                                                    class="badge badge-primary pull-right text-white">{{ $training->year ?? 'N/A' }}
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                        </div>


                    </div>
                </div>
                <div class="gallery my-gallery card-body grid grid-cols-12 card-gap !mb-[30px] !pb-0" itemscope=""
                    data-pswp-uid="1">
                    @php
                        $mediaCollections = [
                            'photo' => 'Photo',
                            'citizenship' => 'Citizenship',
                            'ward_recommendation' => 'Ward Recommendation',
                            'health_report' => 'Health Report',
                            'full_photo' => 'Full Photo',
                            'video' => 'Video',
                            'decision' => 'Decision',
                        ];
                    @endphp

                    @foreach ($mediaCollections as $collection => $label)
                        @foreach ($applicant->getMedia($collection) as $media)
                            <figure class="col-span-3 xl:col-span-4 md:col-span-6" itemprop="associatedMedia" itemscope>
                                <a target="_blank" href="{{ $media->getUrl() }}" itemprop="contentUrl"
                                    data-size="1600x950">

                                    @php
                                        $extension = strtolower(pathinfo($media->file_name, PATHINFO_EXTENSION));
                                    @endphp

                                    @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                        <img class="img-thumbnail" src="{{ $media->getUrl() ?? $media->getUrl() }}"
                                            style="height: 200px; width: 100%; object-fit: cover;"
                                            itemprop="thumbnail" alt="{{ $label }}">
                                    @elseif($extension === 'pdf')
                                        <!-- PDF Icon -->
                                        <div class="flex items-center justify-center bg-gray-200 text-red-600 font-bold"
                                            style="height: 200px; width: 100%;">
                                            <i data-feather="file-text" class="text-4xl"></i>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-center bg-gray-200 text-gray-600 font-bold"
                                            style="height: 200px; width: 100%;">
                                            Unknown File
                                        </div>
                                    @endif
                                </a>

                                <figcaption itemprop="caption description" class="text-center mt-1">
                                    {{ $label }}</figcaption>
                            </figure>
                        @endforeach
                    @endforeach

                </div>
            </div>

        </div>
        <div class="col-span-3 xl:col-span-12 xl-40 box-col-12">
            @can('approve_disable_applicants')
                @if ($applicant->status !== 'approved')
                    <div class="default-according style-1 faq-accordion job-accordion">
                        <div id="accordionExample">
                            <div class="card accordion">
                                <div class="card-header accordion-item" id="headingOne">
                                    <h2 class="accordion-header relative">
                                        <button class="accordion-button btn btn-link btn-block text-start" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">Approve
                                            Applicant</button>
                                    </h2>
                                    <div class="accordion-collapse collapse show" id="collapseOne"
                                        aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="card-body filter-cards-view animate-chk">
                                            <form wire:submit.prevent="store" enctype="multipart/form-data">

                                                <!-- Base Disability Type -->
                                                <div class="mb-3">
                                                    <label for="baseDisability"
                                                        class="form-label">{{ __('disability.group') }}</label>
                                                    <select id="baseDisability" class="form-select"
                                                        wire:model="incapacitated_base_disability_type_id">
                                                        <option value="">{{ __('disability.group') }}
                                                        </option>
                                                        @foreach ($this->disabilityGroup as $group)
                                                            <option value="{{ $group->id }}">
                                                                {{ app()->getLocale() === 'en' ? $group->name_english : $group->name_nepali }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('incapacitated_base_disability_type_id')
                                                        <span class="font-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <!-- Specific Disability Type -->
                                                <div class="mb-3">
                                                    <label for="disabilityType"
                                                        class="form-label">{{ __('disability.type') }}</label>
                                                    <select id="disabilityType" class="form-select"
                                                        wire:model="disability_type_id">
                                                        <option value="">{{ __('disability.type') }}
                                                        </option>
                                                        @foreach ($this->disabilityType as $type)
                                                            <option value="{{ $type->id }}">
                                                                {{ app()->getLocale() === 'en' ? $type->name_english : $type->name_nepali }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('disability_type_id')
                                                        <span class="font-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <!-- Decision File Upload -->
                                                <div class="mb-3">
                                                    <label for="decisionFile" class="form-label">Decision
                                                        Document</label>
                                                    <input type="file" id="decisionFile" class="form-control"
                                                        wire:model="decision">
                                                    @error('decision')
                                                        <span class="font-danger">{{ $message }}</span>
                                                    @enderror

                                                    @if ($decision)
                                                        <div class="mt-2">
                                                            <p>Selected File:
                                                                {{ $decision->getClientOriginalName() }}
                                                            </p>
                                                            @if (in_array($decision->getClientOriginalExtension(), ['jpg', 'jpeg', 'png', 'gif']))
                                                                <img src="{{ $decision->temporaryUrl() }}"
                                                                    class="img-thumbnail" style="max-height:150px;">
                                                            @elseif($decision->getClientOriginalExtension() === 'pdf')
                                                                <i data-feather="file-text" class="font-danger"
                                                                    style="font-size: 2rem;"></i>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>

                                                <!-- Approved Date -->
                                                <div class="mb-3">
                                                    <label for="approvedDate" class="form-label">Approved
                                                        Date</label>
                                                    <input type="date" id="approvedDate" class="form-control"
                                                        wire:model="approved_date">
                                                    @error('approved_date')
                                                        <span class="font-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="card_number" class="form-label">Card Number</label>
                                                    <input type="text" id="card_number" class="form-control"
                                                        wire:model="card_number">
                                                    @error('card_number')
                                                        <span class="font-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <button type="submit"
                                                    class="btn btn-block btn-primary !text-center !text-white">Approve
                                                    Applicant</button>
                                            </form>



                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                @endif
            @endcan
            <div class="col-span-4 xxl:col-span-5 xl:col-span-12 box-col-12 notification">
                <div class="card">
                    <div class="card-header">
                        <h5>Applicant Timeline</h5>
                        <p class="f-m-light mt-1">This timeline shows all activity done to the applicant</p>
                    </div>
                    <div class="card-body dark-timeline">
                        <ul>
                            @foreach ($applicant->activities()->latest()->get() as $activity)
                                <li class="flex">
                                    <!-- Dot Color based on event type -->
                                    @php
                                        $dotClass = match ($activity->description) {
                                            'created' => 'activity-dot-primary',
                                            'updated' => 'activity-dot-warning',
                                            'deleted' => 'activity-dot-secondary',
                                            default => 'activity-dot-info',
                                        };
                                    @endphp
                                    <div class="{{ $dotClass }}"></div>

                                    <div class="w-full ms-3">
                                        <!-- Date and time -->
                                        <p class="flex justify-between mb-2">
                                            <span class="date-content light-background">
                                                {{ $activity->created_at->format('jS M, Y') }}
                                            </span>
                                            <span>{{ $activity->created_at->diffForHumans() }}</span>
                                        </p>

                                        <!-- Event title -->
                                        <h6>
                                            {{ ucfirst($activity->description) }} by
                                            {{ $activity->causer?->name ?? 'System' }}
                                            <span class="dot-notification"></span>
                                        </h6>

                                        <!-- Event details -->
                                        <p class="f-light">
                                            {{-- @if ($activity->properties['attributes'] ?? false)
                                                @php
                                                    $details = collect($activity->properties['attributes'])
                                                        ->map(function ($value, $key) {
                                                            return "<strong>$key:</strong> $value";
                                                        })
                                                        ->implode('<br>');
                                                @endphp
                                                {!! $details !!}
                                            @else
                                                No additional details
                                            @endif --}}
                                        </p>

                                        <!-- Media (if any, like decision file) -->
                                        @if ($activity->description === 'updated' && isset($activity->properties['attributes']['decision']))
                                            <div class="recent-images mt-2">
                                                <ul class="flex gap-2">
                                                    @php
                                                        $file = $activity->properties['attributes']['decision'];
                                                        $ext = pathinfo($file, PATHINFO_EXTENSION);
                                                    @endphp
                                                    <li>
                                                        <div class="recent-img-wrap">
                                                            @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                                                <img src="{{ asset('storage/' . $file) }}"
                                                                    alt="file" class="img-thumbnail"
                                                                    style="max-height:80px;">
                                                            @elseif($ext === 'pdf')
                                                                <i data-feather="file-text" class="text-danger"
                                                                    style="font-size: 2rem;"></i>
                                                            @else
                                                                <span>{{ $file }}</span>
                                                            @endif
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @can('print_disable_applicants')
        @if ($applicant->status === 'approved')
            <div class="grid grid-cols-12 gap-3">
                <div class="col-span-12">
                    <div class="flex gap-3 mb-4">
                        <button wire:click="$dispatch('print-nepali-card')"
                            class="hover:text-white text-white btn
                            btn-primary">
                            Print Nepali Card
                        </button>

                        <button wire:click="$dispatch('print-english-card')"
                            class="hover:text-white text-white btn btn-success">
                            Print English Card
                        </button>
                    </div>
                </div>
                <style>
                    .print-area {
                        font-size: 10px;
                    }

                    .print-area {
                        margin: 0px;
                    }

                    /* PRINT SETTINGS FOR CARD PRINTER */
                    @media print {

                        @page {
                            size: 85.6mm 54mm;
                            margin: 0;
                            orientation: landscape;
                        }

                        html,
                        body {
                            width: 85.6mm;
                            height: 54mm;
                            margin: 0;
                            padding: 0;
                            overflow: hidden;
                            background: #fff;
                        }

                        /* Hide everything */
                        body * {
                            visibility: hidden;
                        }

                        /* Show only print section */
                        .print-area,
                        .print-area * {
                            visibility: visible;
                        }

                        .print-area .title {
                            font-size: 2px;
                        }

                        .print-area {
                            position: absolute;
                            left: 0;
                            top: 0;
                            width: 85.6mm;
                            height: 54mm;
                            box-sizing: border-box;
                        }

                        /* Avoid printer scaling */
                        img {
                            max-width: 100%;
                            max-height: 100%;
                        }
                    }
                </style>

                <div class="col-span-6">
                    <div id="print-nepali-card" class="print-area" style="margin:0px !important;">

                        <div class="card p-3">

                            {{-- HEADER --}}
                            <div class="grid grid-cols-12 items-center mb-2">

                                {{-- Logo --}}
                                <div class="col-span-3">
                                    <img src="{{ $applicant?->customer->getFirstMediaUrl('logo') }}"
                                        style="width: 40px; height: 20px;" alt="Logo">
                                </div>

                                {{-- Office Title + Stamp --}}
                                <div class="col-span-6 text-center relative">
                                    <img src="{{ $applicant?->customer->getFirstMediaUrl('stamp') }}" alt="Stamp"
                                        class="absolute  top-0"
                                        style="margin-left: -30px; margin-top:-20px; width: 50px;">

                                    <div class="text-red-600 font-bold text-xs leading-tight" style="font-size: 10px;">
                                        {!! $applicant?->customer->addressNp() !!}
                                    </div>
                                </div>

                                {{-- Applicant Photo --}}
                                <div class="col-span-3 text-right">
                                    <img src="{{ $applicant->getFirstMediaUrl('photo') }}"
                                        style="object-fit:contain; width: 40px; height: 20px;" alt="Applicant Photo">
                                </div>
                            </div>

                            {{-- CARD TITLE --}}
                            <div class="px-6 mt-1">
                                <div class="text-white text-center font-bold py-2 title"
                                    style="background: {{ $applicant->incapacitatedBaseDisabilityType->color }}; font-size:8px;">
                                    अपाङ्गता परिचय पत्र
                                </div>
                            </div>

                            {{-- DETAILS --}}
                            <div class="mt-2 text-[8px] space-y-1">

                                <div class="flex justify-between" style="font-size: 8px;">
                                    <span>
                                        परिचयपत्र नं :-
                                        <strong>{{ str_pad($applicant->card_number, 3, '0', STR_PAD_LEFT) }}</strong>
                                    </span>
                                    <span>
                                        परिचय पत्रको प्रकार :
                                        <strong class="text-base">
                                            {{ $applicant->incapacitatedBaseDisabilityType?->name_nepali }}
                                        </strong>
                                    </span>
                                </div>

                                <div class="flex justify-between" style="font-size: 8px;">
                                    <span>
                                        नाम, थर :-
                                        <strong>{{ $applicant->full_name_np }}</strong>
                                    </span>
                                    <span>
                                        जन्म मिति :
                                        <strong>{{ $applicant->dob_nep }}</strong>
                                    </span>
                                </div>

                                <div class="flex justify-between" style="font-size: 8px;">
                                    <span>
                                        ठेगाना :
                                        {{ $applicant?->addresses[0]?->province->name_np }},
                                        {{ $applicant?->addresses[0]?->district->name_np }} जिल्ला,
                                        {{ $applicant?->addresses[0]?->municipality->name_np }} वडा नं.
                                        <strong>{{ $applicant?->addresses[0]?->ward?->ward_number }}</strong>
                                    </span>
                                    <span style="font-size: 8px;">
                                        लिङ्ग :
                                        <strong>
                                            {{ $applicant->sex === 'male' ? 'पुरुष' : ($applicant->sex === 'female' ? 'महिला' : 'अन्य') }}
                                        </strong>
                                    </span>
                                </div>

                                <div class="flex justify-between" style="font-size: 8px;">
                                    <span>
                                        प्रकृतिको आधारमा :
                                        <strong>{{ $applicant->disabilityType?->name_nepali }}</strong>
                                    </span>
                                    <span>
                                        गम्भीरता :
                                        <strong>{{ $applicant->incapacitatedBaseDisabilityType?->severity_name_nepali }}</strong>
                                    </span>
                                </div>

                                <div class="flex justify-between" style="font-size: 8px;">
                                    <span>
                                        बाबु/आमा वा संरक्षक :
                                        <strong>{{ $applicant->guardians[0]?->name }}</strong>
                                    </span>
                                    <span>
                                        नागरिकता नं :
                                        <strong>{{ $applicant->citizenship_number }}</strong>
                                    </span>
                                </div>
                            </div>

                            {{-- CERTIFICATION --}}
                            <div class="mt-3" style="font-size: 8px;">

                                <div class="font-bold underline mb-1" style="font-size: 8px;">
                                    परिचयपत्र प्रमाणित गर्ने :
                                </div>

                                <div class="grid grid-cols-12 items-center" style="font-size: 8px;">

                                    <div class="col-span-3" style="font-size: 8px;">
                                        नाम, थर <br>
                                        <strong>{{ $applicant?->customer?->firstActiveAdmin->name_nepali }}</strong>
                                    </div>

                                    <div class="col-span-2" style="font-size: 8px;">
                                        हस्ताक्षर <br>
                                        <img src="{{ $applicant?->customer?->firstActiveAdmin->getFirstMediaUrl('red_signature') }}"
                                            height="15" style="height: 30px;" alt="Signature">
                                    </div>

                                    <div class="col-span-4 text-center" style="font-size: 8px;">
                                        पद <br>
                                        <strong>{{ $applicant?->customer?->firstActiveAdmin->designation_nepali }}</strong>
                                    </div>

                                    <div class="col-span-3 text-right" style="font-size: 8px;">
                                        जारी मिति <br>
                                        <strong>{{ $applicant->approved_date }}</strong>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-span-6">
                    <div id="print-english-card" class="print-area">

                        <div class="card p-3">

                            {{-- HEADER --}}
                            <div class="grid grid-cols-12 items-center mb-2">

                                {{-- Logo --}}
                                <div class="col-span-3">
                                    <img src="{{ $applicant?->customer->getFirstMediaUrl('logo') }}" height="30"
                                        width="100" alt="Logo">
                                </div>

                                {{-- Office Title + Stamp --}}
                                <div class="col-span-6 text-center relative">
                                    <img src="{{ $applicant?->customer->getFirstMediaUrl('stamp') }}" alt="Stamp"
                                        class="absolute  top-0" height="50" width="110"
                                        style="margin-left: -45px; margin-top:-20px;">

                                    <div class="text-red-600 font-bold text-xs leading-tight">
                                        {!! $applicant->customer?->addressEn() !!}
                                    </div>
                                </div>

                                {{-- Applicant Photo --}}
                                <div class="col-span-3 text-right">
                                    <img src="{{ $applicant->getFirstMediaUrl('photo') }}" height="100"
                                        width="100" style="object-fit:contain" alt="Applicant Photo">
                                </div>
                            </div>

                            {{-- CARD TITLE --}}
                            <div class="px-6 mt-1">
                                <div class="text-white text-center text-xs font-bold py-2"
                                    style="background: {{ $applicant->incapacitatedBaseDisabilityType->color }}">
                                    DISABILITY IDENTITY CARD
                                </div>
                            </div>

                            {{-- DETAILS --}}
                            <div class="mt-2 text-[8px] space-y-1">

                                <div class="flex justify-between">
                                    <span>
                                        ID Card No :-
                                        <strong>{{ str_pad($applicant->card_number, 3, '0', STR_PAD_LEFT) }}</strong>
                                    </span>
                                    <span>
                                        ID Card Type :
                                        <strong class="text-base">
                                            {{ $applicant->incapacitatedBaseDisabilityType?->name_english }}
                                        </strong>
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span>
                                        Full Name :-
                                        <strong>{{ $applicant->full_name_en }}</strong>
                                    </span>
                                    <span>
                                        Date of Birth :
                                        <strong>{{ $applicant->dob_eng }}</strong>
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span>
                                        Address :
                                        {{ $applicant?->addresses[0]?->province->name_en }},
                                        {{ $applicant?->addresses[0]?->district->name_en }} District,
                                        {{ $applicant?->addresses[0]?->municipality->name_en }} Ward No.
                                        <strong>{{ $applicant?->addresses[0]?->ward?->ward_number }}</strong>
                                    </span>
                                    <span>
                                        Sex :
                                        <strong>
                                            {{ $applicant->sex }}
                                        </strong>
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span>
                                        Type of Disability :
                                        <strong>{{ $applicant->disabilityType?->name_english }}</strong>
                                    </span>
                                    <span>
                                        Severity :
                                        <strong>{{ $applicant->incapacitatedBaseDisabilityType?->severity_name_english }}</strong>
                                    </span>
                                </div>
                            </div>

                            {{-- CERTIFICATION --}}
                            <div class="mt-3 text-[8px]">

                                <div class="font-bold underline mb-1">
                                    ID CARD CERTIFYING OFFICIAL :
                                </div>

                                <div class="grid grid-cols-12 items-center">

                                    <div class="col-span-3">
                                        Name <br>
                                        <strong>{{ $applicant?->customer?->firstActiveAdmin->name }}</strong>
                                    </div>

                                    <div class="col-span-2">
                                        Signature <br>
                                        <img src="{{ $applicant?->customer?->firstActiveAdmin->getFirstMediaUrl('black_signature') }}"
                                            height="15" style="height: 30px;" alt="Signature">
                                    </div>

                                    <div class="col-span-4 text-center">
                                        Designation <br>
                                        <strong>{{ $applicant?->customer?->firstActiveAdmin->designation }}</strong>
                                    </div>

                                    <div class="col-span-3 text-right">
                                        Approved <br>
                                        <strong>{{ $applicant->approved_date }}</strong>
                                    </div>


                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        @endif
    @endcan


</div>
</div>



<script>
    function printSection(sectionId) {
        const content = document.getElementById(sectionId).innerHTML;
        const original = document.body.innerHTML;

        document.body.innerHTML = content;
        window.print();
        document.body.innerHTML = original;
        location.reload(); // restore Livewire safely
    }

    document.addEventListener('livewire:init', () => {

        Livewire.on('print-nepali-card', () => {
            printSection('print-nepali-card');
        });

        Livewire.on('print-english-card', () => {
            printSection('print-english-card');
        });

    });
</script>
