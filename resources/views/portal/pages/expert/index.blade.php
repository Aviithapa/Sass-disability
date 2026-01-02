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
                                        Experts List
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-12 xxl:col-span-12 box-col-12 ord-xl-iii box-ord-3">
                        <div class="card heading-space">
                            <div class="card-header card-no-border">
                                <h5>Expert Profiles</h5>
                            </div>
                            <div class="card-body px-0 pt-0">
                                <div class="overflow-x-auto custom-scrollbar">
                                    <table class="table table-bordered" id="experts-table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Actions</th>
                                                <th>Full Name</th>
                                                <th>Qualification</th>
                                                <th>Affiliation</th>
                                                <th>Key Expertise</th>
                                                <th>Experience (Years)</th>
                                                <th>Trainings Attended</th>
                                                <th>Trainings Delivered</th>
                                                <th>Training Materials</th>
                                                <th>CV</th>
                                                <th>Availability</th>
                                                <th>Availability to Contribute</th>
                                                <th>Brief Summary</th>
                                                <th>Additional Information</th>
                                                <th>Applied At</th>
                                                <th>Status</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($experts as $expert)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td class="flex gap-4 items-center">

                                                        <!-- Download CV -->
                                                        @if ($expert->getFirstMedia('cv'))
                                                            <a href="{{ route('experts.download-cv', $expert->id) }}"
                                                                title="Download CV">
                                                                <i data-feather="download" class="text-blue-500"></i>
                                                            </a>
                                                        @endif

                                                        <!-- Approve -->
                                                        <i data-feather="check" style="color: green;" data-bs-toggle="modal"
                                                            data-bs-target="#approveModal{{ $expert->id }}"></i>
                                                        <div class="modal fade" id="approveModal{{ $expert->id }}"
                                                            tabindex="-1"
                                                            aria-labelledby="approveModalLabel{{ $expert->id }}"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <form action="{{ route('experts.approve', $expert->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title"
                                                                                id="approveModalLabel{{ $expert->id }}">
                                                                                Approve Expert,
                                                                                {{ $expert->name_of_expert }}
                                                                            </h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <p>Are you sure you want to approve this expert?
                                                                            </p>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button"
                                                                                class="btn btn-secondary text-white"
                                                                                data-bs-dismiss="modal">Cancel</button>
                                                                            <button type="submit"
                                                                                class="btn btn-success text-white">Approve</button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>

                                                        <!-- Reject -->
                                                        <i data-feather="x-circle" class="text-red-500"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#rejectModal{{ $expert->id }}"></i>
                                                        <div class="modal fade" id="rejectModal{{ $expert->id }}"
                                                            tabindex="-1"
                                                            aria-labelledby="rejectModalLabel{{ $expert->id }}"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <form action="{{ route('experts.reject', $expert->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title"
                                                                                id="rejectModalLabel{{ $expert->id }}">
                                                                                Reject Expert</h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <label for="remarks{{ $expert->id }}"
                                                                                class="form-label">Remarks</label>
                                                                            <textarea name="remarks" id="remarks{{ $expert->id }}" class="form-control" rows="3"
                                                                                placeholder="Enter reason for rejection" required></textarea>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary"
                                                                                data-bs-dismiss="modal">Cancel</button>
                                                                            <button type="submit"
                                                                                class="btn btn-danger">Reject</button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>

                                                    </td>

                                                    <td>{{ $expert->name_of_expert ?? 'N/A' }}</td>
                                                    <td>{{ $expert->qualification ?? 'N/A' }}</td>
                                                    <td>{{ $expert->affiliation ?? 'N/A' }}</td>
                                                    <td>{{ $expert->key_expertise ?? 'N/A' }}</td>
                                                    <td>{{ $expert->experience ?? '0' }}</td>
                                                    <td>{{ $expert->trainings_attended ?? 'N/A' }}</td>
                                                    <td>{{ $expert->trainings_delivered ?? 'N/A' }}</td>
                                                    <td>
                                                        @if ($expert->getMedia('training_materials')->count())
                                                            <ul>
                                                                @foreach ($expert->getMedia('training_materials') as $file)
                                                                    <li>
                                                                        <a href="{{ $file->getUrl() }}" target="_blank">
                                                                            {{ $file->file_name }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($expert->getFirstMedia('cv'))
                                                            <a href="{{ $expert->getFirstMedia('cv')->getUrl() }}"
                                                                target="_blank">
                                                                {{ $expert->getFirstMedia('cv')->file_name }}
                                                            </a>
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                    <td>{{ $expert->availability ? 'Yes' : 'No' }}</td>
                                                    <td>{{ $expert->availability_to_contribute ?? 'N/A' }}</td>
                                                    <td>{{ $expert->brief_summary ?? 'N/A' }}</td>
                                                    <td>{{ $expert->additional_information ?? 'N/A' }}</td>
                                                    <td>{{ $expert->created_at->format('d M Y') }}</td>
                                                    <td>{{ $expert->status }}</td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
