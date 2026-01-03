<div>
    <div class="container main-tasks">
        <div class="email-wrap bookmark-wrap">
            <div class="grid grid-cols-12 gap-3 main-bookmark">
                <div class="col-span-12 xxl:col-span-12 box-col-12" style="background: white;">
                    <div class="flex justify-between m-10 ">

                        <h5></h5>
                        <a class="btn btn-primary font-medium text-white inline-block hover:text-white mr-5 mt-3"
                            href="{{ route('dashboard.disability.applicant.create') }}"><i feather-icon="add"></i>Add New
                            Applicant</a>
                    </div>
                    <div class="card heading-space">

                        <div class="card-header card-no-border" style="padding: 19px 200px 19px 100px;">

                        </div>
                        <div class="card-body px-0 pt-0 common-task-table">
                            <div class="overflow-x-auto custom-scrollbar">
                                <div id="main-task-table_wrapper" class="dt-container dt-empty-footer">
                                    <div class="dt-layout-row">
                                        <div class="dt-layout-cell dt-start ">

                                            <div class="dt-length"><select name="main-task-table_length"
                                                    aria-controls="main-task-table" wire:model.live="perPage"
                                                    class="dt-input" id="dt-length-0">
                                                    <option value="10">10</option>
                                                    <option value="20">20</option>
                                                    <option value="50">50</option>
                                                    <option value="50">100</option>
                                                </select><label for="dt-length-0">
                                                    {{ __('entries_per_page') }}</label>
                                            </div>
                                        </div>

                                        <div class="dt-layout-cell dt-end flex justify-between">

                                            <div class="dt-search" style="margin-right: 20px;">
                                                <label for="dt-search-0">{{ __('search') }}:</label><input
                                                    type="text" wire:model.live.debounce.500ms="search"
                                                    class="dt-input" id="dt-search-0" placeholder=""
                                                    aria-controls="main-task-table">
                                            </div>

                                        </div>
                                    </div>
                                    <div class="dt-layout-row dt-layout-table mt-5">
                                        <div class="dt-layout-cell ">
                                            <table class="table dataTable" aria-describedby="main-task-table_info">

                                                <thead>
                                                    <tr role="row">
                                                        <th>#</th>
                                                        <th>{{ __('name') }}</th>
                                                        <th>Date of birth</th>
                                                        <th>sex</th>
                                                        <th> Citizenship Number</th>
                                                        <th> Blood Group </th>

                                                        <th>{{ __('status') }}</th>
                                                        <th>{{ __('actions') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($this->applicants as $index => $applicant)
                                                        <tr>
                                                            <td>
                                                                <x-table-serial-number :paginator="$this->applicants"
                                                                    :index="$index" :key="$applicant->id" />
                                                            </td>

                                                            <td>{{ $applicant->full_name_en }}
                                                            </td>
                                                            <td>{{ $applicant->dob_nep }}
                                                            </td>
                                                            <td>{{ $applicant->sex }}
                                                            </td>
                                                            <td>{{ $applicant->citizenship_number }}
                                                            </td>
                                                            <td>{{ $applicant->blood_group }}
                                                            </td>
                                                            <td>{{ $applicant->status }}
                                                            </td>

                                                            <td class="flex gap-3">
                                                                <div wire:ignore>
                                                                    <a href="{{ route('dashboard.disability.applicant.show', $applicant) }}"
                                                                        class="btn-icon font-success">
                                                                        View
                                                                    </a>
                                                                </div>

                                                                <!-- Edit -->
                                                                <div wire:ignore>
                                                                    <a href="{{ route('dashboard.disability.applicant.edit', ['id' => $applicant->id]) }}"
                                                                        class="btn-icon font-info">
                                                                        Edit
                                                                    </a>
                                                                </div>

                                                                <!-- Delete -->
                                                                <div wire:ignore>
                                                                    <button
                                                                        wire:click="confirmDelete({{ $applicant->id }})"
                                                                        class="btn-icon font-danger">
                                                                        Delete
                                                                    </button>
                                                                </div>
                                                            </td>




                                                        </tr>
                                                    @endforeach

                                                </tbody>
                                                <tfoot></tfoot>
                                            </table>
                                        </div>
                                    </div>

                                    <x-table-pagination :paginator="$this->applicants" />

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
