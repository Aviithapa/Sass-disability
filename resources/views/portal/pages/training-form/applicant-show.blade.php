@extends('portal.layout.app')

@section('content')
    <div class="container dashboard-2">
        <div class="grid grid-cols-12 card-gap size-column">
            <div class="col-span-12 xxl:col-span-12 box-col-12 grid-ed-12">
                <div class="grid grid-cols-12 card-gap">
                    <div class="col-span-12">
                        <div class="card">
                            <div class="card-body main-title-box">
                                <div class="common-space gap-2">
                                    <h6 class="f-light">
                                        Welcome to the config('app.name') Training Application Forms
                                    </h6>
                                    <div class="e-common-button flex flex-wrap">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>User Profile Details</h5>
                            </div>
                            <div class="card-body">
                                <table class="table-auto w-full text-left border-collapse border border-gray-200">
                                    <tbody>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">First Name</th>
                                            <td class="px-4 py-2">{{ $formApplication->first_name ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Middle Name</th>
                                            <td class="px-4 py-2">{{ $formApplication->middle_name ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Last Name</th>
                                            <td class="px-4 py-2">{{ $formApplication->last_name ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Council Registration Number</th>
                                            <td class="px-4 py-2">{{ $formApplication->registration_number ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Designation</th>
                                            <td class="px-4 py-2">{{ $formApplication->designation ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Gender</th>
                                            <td class="px-4 py-2">{{ $formApplication->gender ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Date of Birth</th>
                                            <td class="px-4 py-2">{{ $formApplication->dob ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Citizenship Number</th>
                                            <td class="px-4 py-2">{{ $formApplication->citizenship_number ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Issued District</th>
                                            <td class="px-4 py-2">{{ $formApplication->issued_district ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Email</th>
                                            <td class="px-4 py-2">{{ $formApplication->email ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Contact Number</th>
                                            <td class="px-4 py-2">{{ $formApplication->contact_number ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Qualification</th>
                                            <td class="px-4 py-2">{{ $formApplication->qualification ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Institution Attended</th>
                                            <td class="px-4 py-2">{{ $formApplication->institution_attended ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Year of Graduation</th>
                                            <td class="px-4 py-2">{{ $formApplication->graduation_year ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Current Workplace</th>
                                            <td class="px-4 py-2">{{ $formApplication->workplace_name ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Workplace Address</th>
                                            <td class="px-4 py-2">{{ $formApplication->workplace_address ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Position</th>
                                            <td class="px-4 py-2">{{ $formApplication->position ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Employment Type</th>
                                            <td class="px-4 py-2">{{ $formApplication->employment_type ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Major Roles and Responsibilities</th>
                                            <td class="px-4 py-2">{{ $formApplication->roles ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Reason for attending</th>
                                            <td class="px-4 py-2">{{ $formApplication->training_reason ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Declaration Date</th>
                                            <td class="px-4 py-2">{{ $formApplication->declaration_date ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Declaration Place</th>
                                            <td class="px-4 py-2">{{ $formApplication->declaration_place ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Details of Experience</th>
                                            <td class="px-4 py-2">{{ $formApplication->details_of_experience ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Expectations</th>
                                            <td class="px-4 py-2">{{ $formApplication->expectations ?? '-' }}</td>
                                        </tr>
                                        <tr class="border border-gray-200">
                                            <th class="px-4 py-2 font-medium">Photo</th>
                                            <td class="px-4 py-2">
                                                @if ($formApplication->hasMedia('profile_photo'))
                                                    <div class="mb-3">
                                                        <img src="{{ $formApplication->getFirstMediaUrl('profile_photo') }}"
                                                            alt="Profile" style="max-width:200px;">

                                                    </div>
                                                @endif
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                                <div style="page-break-before: always; page-break-after: always;">
                                    <div class="px-4 py-2 font-medium">Certificate</div>
                                    <div class="px-4 py-2" style="text-align: center;">
                                        @if (isset($formApplication) && $formApplication->hasMedia('certificate_front'))
                                            <div class="mb-3">
                                                <img src="{{ $formApplication->getFirstMediaUrl('certificate_front') }}"
                                                    alt="Certificate Front" class="img-thumbnail"
                                                    style="max-width: 200px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div style="page-break-before: always; page-break-after: always;">
                                    <div class="px-4 py-2 font-medium">Voucher</div>
                                    <div class="px-4 py-2" style="text-align: center;">
                                        @if (isset($formApplication) && $formApplication->hasMedia('voucher'))
                                            <div class="mb-3">
                                                <img src="{{ $formApplication->getFirstMediaUrl('voucher') }}"
                                                    alt="Voucher" class="img-thumbnail" style="max-width: 200px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>






                    </div>

                </div>
            </div>

        </div>
    </div>
    <!-- footer start-->
@endsection
