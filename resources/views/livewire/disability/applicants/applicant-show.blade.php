<div class="container social-app-profile1">
    <div class="user-profile social-app-profile tabs">
        <div class="grid grid-cols-12 card-gap">
            <!-- user profile first-style start-->
            <div class="col-span-12 box-col-12">
                <div class="card hovercard text-center common-user-image">
                    <div>
                        <div class="user-image">
                            <div class="avatar">
                                <div class="common-align">
                                    <div>
                                        <img id="output" src="{{ $applicant->getFirstMediaUrl('profile') }}"
                                            alt="Profile Image">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="info market-tabs">
                        <ul class="nav tab-links border-tab tabs-social">
                            <li>
                                <div class="user-designation"></div>
                                <div class="title">{{ $applicant->full_name_en }}</div>
                                <div class="desc mt-2">{{ $applicant->full_name_np }}</div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-content">
            <div class="tab-pan active show" data-tabcontent="1">
                <div class="grid grid-cols-12 card-gap">
                    <div class="col-span-8 xl:col-span-12 xl-100 box-col-12">
                        <div class="default-according style-1 faq-accordion job-accordion accordion" id="accordionoc1">
                            <div class="grid grid-cols-12 card-gap">
                                <div
                                    class="col-span-12 xl:col-span-6 lg:col-span-12 xl-50 box-col-6 order-xxl-i [@media(min-width:320px)_and_(max-width:1660px)]:order-[1]">
                                    <div class="card accordion-item">
                                        <div class="card-header accordion-header">
                                            <h5 class="accordion-button collapsed mb-0">
                                                <button class="btn btn-link" data-bs-toggle="collapse"
                                                    data-bs-target="#collapseicon2" aria-expanded="true"
                                                    aria-controls="collapseicon2">Profile Intro</button>
                                            </h5>
                                        </div>
                                        <div class="accordion-collapse collapse show" id="collapseicon2"
                                            aria-labelledby="collapseicon2" data-bs-parent="#accordion">
                                            <div class="card-body accordion-body filter-cards-view">
                                                <ul class="list-disc pl-5 text-sm mb-4">
                                                    <li><strong>Sex:</strong> {{ ucfirst($applicant->sex) }}</li>
                                                    <li><strong>Age:</strong> {{ $applicant->age }}</li>
                                                    <li><strong>DOB (AD):</strong> {{ $applicant->dob_eng }}</li>
                                                    <li><strong>DOB (BS):</strong> {{ $applicant->dob_nep }}</li>
                                                    <li><strong>Blood Group:</strong> {{ $applicant->blood_group }}</li>
                                                    <li><strong>Phone:</strong> {{ $applicant->phone_number }}</li>
                                                </ul>

                                            </div>
                                        </div>
                                    </div>
                                </div>



                            </div>
                        </div>
                    </div>
                    <div class="col-span-4 xl:col-span-12 xl-100 box-col-12">
                        <div class="default-according style-1 faq-accordion job-accordion accordion" id="accordionoc1">
                            <div class="grid grid-cols-12 card-gap">
                                <div
                                    class="col-span-12 xl:col-span-6 lg:col-span-12 xl-50 box-col-6 order-xxl-i [@media(min-width:320px)_and_(max-width:1660px)]:order-[1]">
                                    <div class="card accordion-item">
                                        <div class="card-header accordion-header">
                                            <h5 class="accordion-button collapsed mb-0">
                                                <button class="btn btn-link" data-bs-toggle="collapse"
                                                    data-bs-target="#collapseicon2" aria-expanded="true"
                                                    aria-controls="collapseicon2">Profile Intro</button>
                                            </h5>
                                        </div>
                                        <div class="accordion-collapse collapse show" id="collapseicon2"
                                            aria-labelledby="collapseicon2" data-bs-parent="#accordion">
                                            <div class="card-body accordion-body filter-cards-view">
                                                <ul class="list-disc pl-5 text-sm mb-4">
                                                    <li><strong>Sex:</strong> {{ ucfirst($applicant->sex) }}</li>
                                                    <li><strong>Age:</strong> {{ $applicant->age }}</li>
                                                    <li><strong>DOB (AD):</strong> {{ $applicant->dob_eng }}</li>
                                                    <li><strong>DOB (BS):</strong> {{ $applicant->dob_nep }}</li>
                                                    <li><strong>Blood Group:</strong> {{ $applicant->blood_group }}
                                                    </li>
                                                    <li><strong>Phone:</strong> {{ $applicant->phone_number }}</li>
                                                </ul>

                                            </div>
                                        </div>
                                    </div>
                                </div>



                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
