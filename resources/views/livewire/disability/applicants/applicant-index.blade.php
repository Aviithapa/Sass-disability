<div>
    <div class="container main-tasks">
        <div class="email-wrap bookmark-wrap">
            <div class="grid grid-cols-12 gap-3 main-bookmark">
                <div class="col-span-3 xxl:col-span-12 box-col-6">
                    <div class="md-sidebar"><a class="btn btn-primary md-sidebar-toggle text-white" href="#!">task
                            filter</a>
                        <div class="md-sidebar-aside job-left-aside">
                            <div class="email-left-aside">
                                <div class="card">
                                    <div class="card-body custom-scrollbar">
                                        <div class="email-app-sidebar left-bookmark task-sidebar">

                                            <ul class="nav main-menu" role="tablist">
                                                <li class="nav-item">
                                                    <button
                                                        class="badge-light-primary btn-block btn-mail w-full flex items-center"
                                                        type="button" data-bs-toggle="modal"
                                                        data-bs-target="#exampleModal"><svg
                                                            xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="feather feather-check-circle me-2">
                                                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                                        </svg> New Task</button>
                                                </li>
                                                <li>
                                                    <form class="grid grid-cols-12 gap-4 needs-validation"
                                                        novalidate="">
                                                        <div class="col-span-12">
                                                            <label class="form-label">Task Status</label>
                                                            <select class="form-select" aria-label="task status">
                                                                <option value="1" selected="">Pending</option>
                                                                <option value="2">In Progress</option>
                                                                <option value="3">On Hold</option>
                                                                <option value="4">Completed</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-span-12">
                                                            <label class="form-label">Task Importance</label>
                                                            <select class="form-select" aria-label="task importance">
                                                                <option value="1" selected="">Low</option>
                                                                <option value="2">Medium</option>
                                                                <option value="3">High</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-span-12">
                                                            <label class="form-label" for="validationTextarea">Task Due
                                                                Date</label>
                                                            <input class="datepicker-here form-control" type="text"
                                                                data-language="en" placeholder="Date">
                                                        </div>
                                                    </form>
                                                </li>
                                                <li>
                                                    <div class="grid grid-cols-12 task-stats gap-3">
                                                        <div class="col-span-12">
                                                            <div class="common-align justify-start">
                                                                <div class="bg-primary"><i
                                                                        class="fa-solid fa-list-check"></i></div>
                                                                <div> <span class="c-o-light">Today's Tasks</span>
                                                                    <h4>20</h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-span-12">
                                                            <div class="common-align justify-start">
                                                                <div class="bg-primary"><i
                                                                        class="fa-solid fa-hourglass-half"></i></div>
                                                                <div> <span class="c-o-light">Incomplete Tasks</span>
                                                                    <h4>45</h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-span-12">
                                                            <div class="common-align justify-start">
                                                                <div class="bg-primary"><i
                                                                        class="fa-regular fa-clock"></i></div>
                                                                <div> <span class="c-o-light">Today's Focus Time</span>
                                                                    <h4>8:45</h4>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-9 xxl:col-span-12 box-col-12">
                    <div class="container main-tasks">
                        <div class="email-wrap bookmark-wrap">
                            <div class="grid grid-cols-12 gap-3 main-bookmark">
                                <div class="col-span-12 xxl:col-span-12 box-col-12" style="background: white;">
                                    <div class="flex justify-between m-10 ">

                                        <h5></h5>
                                        <a class="btn btn-primary font-medium text-white inline-block hover:text-white mr-5 mt-3"
                                            href="{{ route('dashboard.disability.applicant.create') }}"><i
                                                feather-icon="add"></i>Add
                                            Customer</a>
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
                                                                    aria-controls="main-task-table"
                                                                    wire:model.live="perPage" class="dt-input"
                                                                    id="dt-length-0">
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
                                                                <label
                                                                    for="dt-search-0">{{ __('search') }}:</label><input
                                                                    type="text"
                                                                    wire:model.live.debounce.500ms="search"
                                                                    class="dt-input" id="dt-search-0" placeholder=""
                                                                    aria-controls="main-task-table">
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="dt-layout-row dt-layout-table mt-5">
                                                        <div class="dt-layout-cell ">
                                                            <table class="table dataTable"
                                                                aria-describedby="main-task-table_info">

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
                                                                    @foreach ($this->applicants as $index => $customer)
                                                                        <tr>
                                                                            <td>
                                                                                <x-table-serial-number :paginator="$this->applicants"
                                                                                    :index="$index"
                                                                                    :key="$customer->id" />
                                                                            </td>

                                                                            <td>{{ $customer->full_name_en }}
                                                                            </td>
                                                                            <td>{{ $customer->dob_nep }}
                                                                            </td>
                                                                            <td>{{ $customer->sex }}
                                                                            </td>
                                                                            <td>{{ $customer->citizenship_number }}
                                                                            </td>
                                                                            <td>{{ $customer->blood_group }}
                                                                            </td>
                                                                            <td>{{ $customer->status }}
                                                                            </td>

                                                                            <td class="flex gap-3">
                                                                                <div wire:ignore>
                                                                                    <a href="{{ route('dashboard.customers.show', $customer) }}"
                                                                                        class="btn-icon font-success">
                                                                                        View
                                                                                    </a>
                                                                                </div>

                                                                                <!-- Edit -->
                                                                                <div wire:ignore>
                                                                                    <a wire:click="edit({{ $customer->id }})"
                                                                                        class="btn-icon font-info">
                                                                                        Edit
                                                                                    </a>
                                                                                </div>

                                                                                <!-- Delete -->
                                                                                <div wire:ignore>
                                                                                    <button
                                                                                        wire:click="confirmDelete({{ $customer->id }})"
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
            </div>
        </div>

    </div>
</div>
