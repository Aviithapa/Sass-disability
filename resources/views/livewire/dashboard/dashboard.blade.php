<div class="container default-dashboard mt-5">
    <div class="grid grid-cols-12 card-gap widget-grid">
        <div class="col-span-12 xxl:col-span-12 sm:col-span-12 box-col-12">
            <div class="card profile-box">
                <div class="card-body">
                    <div class="flex media-wrapper justify-between">
                        <div class="grow">
                            <div class="greeting-user">
                                <h2 class="font-semibold line-clamp-[1]">{{ __('Welcome') }} {{ Auth::user()->name }}!
                                </h2>
                                <p class="line-clamp-[2]">{{ __('dashboard_message') }}</p>
                                <div class="whatsnew-btn"><a class="btn btn-outline-white"
                                        href="{{ route('dashboard.disability.applicant.create') }}" target="_blank">
                                        Add New Applicant</a></div>
                            </div>
                        </div>

                    </div>
                    <div class="cartoon"><img class="max-w-full h-auto" src="{{ asset('assets/svg/cartoon.svg') }}"
                            alt="Women Working With Laptop"></div>
                </div>
            </div>
        </div>
        <div class="col-span-12 xxl:col-span-12 xl:col-span-12 box-col-12 ord-md-2 ord-custom-2">
            <div class="grid grid-cols-12 card-gap">
                <div class="col-span-12">
                    <h4>{{ __('classification_severity') }}</h4>
                    <div class="grid grid-cols-12 card-gap">
                        @foreach ($this->countsByCategory as $data)
                            <div class="col-span-3 sm:col-span-4">
                                <div class="card widget-1">
                                    <div class="card-body">
                                        <div class="widget-content">
                                            <div class="widget-round" style="border-color: {{ $data->color }}">
                                                <div class="bg-round">
                                                    {{ $data->name_nepali }}
                                                </div>
                                            </div>
                                            <div>
                                                <h4><span class="counter"
                                                        data-target="{{ $data->applicant_details_count }}">{{ $data->applicant_details_count }}</span>
                                                </h4><span class="f-light">{{ $data->severity_name_nepali }}</span>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
                <div class="col-span-12">
                    <h4>{{ __('classification_nature') }}</h4>

                    <div class="grid grid-cols-12 card-gap">
                        @foreach ($this->natureOfDisability as $data)
                            <div class="col-span-3 sm:col-span-4">
                                <div class="card widget-1">
                                    <div class="card-body">
                                        <div class="widget-content">
                                            <div class="widget-round">
                                                <div class="bg-round">

                                                </div>
                                            </div>
                                            <div>
                                                <h4><span class="counter"
                                                        data-target="{{ $data->applicant_details_based_on_nature_of_disability_count }}">{{ $data->applicant_details_based_on_nature_of_disability_count }}</span>
                                                </h4><span class="f-light">{{ $data->name_nepali }}</span>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
