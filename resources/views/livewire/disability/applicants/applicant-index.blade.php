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
                    <div class="card heading-space">
                        <div class="card-header card-no-border">
                            <div class="header-top">
                                <h5>Tasks</h5>
                            </div>
                        </div>
                        <div class="card-body px-0 pt-0 common-task-table">
                            <div class="overflow-x-auto custom-scrollbar">
                                <div id="main-task-table_wrapper" class="dt-container dt-empty-footer">
                                    <div class="dt-layout-row">
                                        <div class="dt-layout-cell dt-start ">
                                            <div class="dt-length"><select name="main-task-table_length"
                                                    aria-controls="main-task-table" class="dt-input" id="dt-length-0">
                                                    <option value="10">10</option>
                                                    <option value="15">15</option>
                                                    <option value="20">20</option>
                                                    <option value="25">25</option>
                                                </select><label for="dt-length-0"> entries per page</label></div>
                                        </div>
                                        <div class="dt-layout-cell dt-end ">
                                            <div class="dt-search"><label for="dt-search-0">Search:</label><input
                                                    type="search" class="dt-input" id="dt-search-0" placeholder=""
                                                    aria-controls="main-task-table"></div>
                                        </div>
                                    </div>
                                    <div class="dt-layout-row dt-layout-table">
                                        <div class="dt-layout-cell ">
                                            <table class="table dataTable" id="main-task-table"
                                                aria-describedby="main-task-table_info">
                                                <colgroup>
                                                    <col>
                                                    <col>
                                                    <col>
                                                    <col>
                                                    <col>
                                                    <col>
                                                    <col>
                                                </colgroup>
                                                <thead>
                                                    <tr role="row">
                                                        <th data-dt-column="0" rowspan="1" colspan="1"
                                                            class="dt-select dt-orderable-none" aria-label=" "><span
                                                                class="dt-column-title"> </span><span
                                                                class="dt-column-order"></span><input
                                                                class="dt-select-checkbox" type="checkbox"
                                                                aria-label="Select all rows"></th>
                                                        <th data-dt-column="1" rowspan="1" colspan="1"
                                                            class="dt-orderable-asc dt-orderable-desc dt-ordering-asc"
                                                            aria-sort="ascending"
                                                            aria-label="Task Name: Activate to invert sorting"
                                                            tabindex="0"><span class="dt-column-title"
                                                                role="button">Task Name</span><span
                                                                class="dt-column-order"></span></th>
                                                        <th class="[@media(max-width:1485px)_and_(min-width:1200px)]:hidden dt-orderable-asc dt-orderable-desc"
                                                            data-dt-column="2" rowspan="1" colspan="1"
                                                            aria-label="Task Details: Activate to sort"
                                                            tabindex="0"><span class="dt-column-title"
                                                                role="button">Task Details</span><span
                                                                class="dt-column-order"></span></th>
                                                        <th data-dt-column="3" rowspan="1" colspan="1"
                                                            class="dt-orderable-asc dt-orderable-desc"
                                                            aria-label="Due Date: Activate to sort" tabindex="0">
                                                            <span class="dt-column-title" role="button">Due
                                                                Date</span><span class="dt-column-order"></span>
                                                        </th>
                                                        <th data-dt-column="4" rowspan="1" colspan="1"
                                                            class="dt-orderable-asc dt-orderable-desc"
                                                            aria-label="Assign To: Activate to sort" tabindex="0">
                                                            <span class="dt-column-title" role="button">Assign
                                                                To</span><span class="dt-column-order"></span>
                                                        </th>
                                                        <th class="[@media(max-width:768px)]:!min-w-[98px] dt-orderable-asc dt-orderable-desc"
                                                            data-dt-column="5" rowspan="1" colspan="1"
                                                            aria-label="Status: Activate to sort" tabindex="0"><span
                                                                class="dt-column-title"
                                                                role="button">Status</span><span
                                                                class="dt-column-order"></span></th>
                                                        <th data-dt-column="6" rowspan="1" colspan="1"
                                                            class="dt-orderable-asc dt-orderable-desc"
                                                            aria-label="Importance: Activate to sort" tabindex="0">
                                                            <span class="dt-column-title"
                                                                role="button">Importance</span><span
                                                                class="dt-column-order"></span>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="dt-select"><input aria-label="Select row"
                                                                class="dt-select-checkbox" type="checkbox"></td>
                                                        <td class="sorting_1">Client Information</td>
                                                        <td
                                                            class="[@media(max-width:1485px)_and_(min-width:1200px)]:hidden">
                                                            <span> Update and confirm the client's contact
                                                                details</span>
                                                        </td>
                                                        <td>11 Aug,2019</td>
                                                        <td>
                                                            <ul class="common-f-start">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Alexis Taylor"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/dashboard/user/10.jpg"
                                                                        alt="user"></li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Andrew Price"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/dashboard/user/11.jpg"
                                                                        alt="user"></li>
                                                            </ul>
                                                        </td>
                                                        <td> <span class="badge badge-light-secondary">On Hold</span>
                                                        </td>
                                                        <td>
                                                            <button class="btn badge-light-primary">Low</button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="dt-select"><input aria-label="Select row"
                                                                class="dt-select-checkbox" type="checkbox"></td>
                                                        <td class="sorting_1">Cloud Based Integration</td>
                                                        <td
                                                            class="[@media(max-width:1485px)_and_(min-width:1200px)]:hidden">
                                                            <span>Connect services to cloud computing
                                                                environments</span>
                                                        </td>
                                                        <td>05 Jun,2023</td>
                                                        <td>
                                                            <ul class="common-f-start">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Jett Maverick"
                                                                    style="position: relative;">
                                                                    <div class="common-circle bg-lighter-primary">J
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                        <td> <span class="badge badge-light-success">Completed</span>
                                                        </td>
                                                        <td>
                                                            <button class="btn badge-light-warning">Medium</button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="dt-select"><input aria-label="Select row"
                                                                class="dt-select-checkbox" type="checkbox"></td>
                                                        <td class="sorting_1">Create Monthly Reports</td>
                                                        <td
                                                            class="[@media(max-width:1485px)_and_(min-width:1200px)]:hidden">
                                                            <span>Compile and evaluate performance data on a monthly
                                                                basis.</span>
                                                        </td>
                                                        <td>25 Dec,2021</td>
                                                        <td>
                                                            <ul class="common-f-start">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Jasper Nightingale"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/dashboard/user/4.jpg"
                                                                        alt="user"></li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Seraphina Evergreen"
                                                                    style="position: relative;">
                                                                    <div class="common-circle bg-lighter-primary">S
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                        <td> <span class="badge badge-light-primary">In Progress</span>
                                                        </td>
                                                        <td>
                                                            <button class="btn badge-light-danger">High</button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="dt-select"><input aria-label="Select row"
                                                                class="dt-select-checkbox" type="checkbox"></td>
                                                        <td class="sorting_1">Data Restore</td>
                                                        <td
                                                            class="[@media(max-width:1485px)_and_(min-width:1200px)]:hidden">
                                                            <span>Plan and carry out data backup operations.</span>
                                                        </td>
                                                        <td>14 Feb,2022</td>
                                                        <td>
                                                            <ul class="common-f-start">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Thomas Jones"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/dashboard-9/user/1.png"
                                                                        alt="user"></li>
                                                            </ul>
                                                        </td>
                                                        <td> <span class="badge badge-light-warning">Pending</span>
                                                        </td>
                                                        <td>
                                                            <button class="btn badge-light-danger">High</button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="dt-select"><input aria-label="Select row"
                                                                class="dt-select-checkbox" type="checkbox"></td>
                                                        <td class="sorting_1">Data Transfer</td>
                                                        <td
                                                            class="[@media(max-width:1485px)_and_(min-width:1200px)]:hidden">
                                                            <span>Securely transfer data across systems</span>
                                                        </td>
                                                        <td>28 Mar,2022</td>
                                                        <td>
                                                            <ul class="common-f-start">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Atlas Stone"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/user/12.png"
                                                                        alt="user"></li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Oceana Meridian"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/user/10.jpg"
                                                                        alt="user"></li>
                                                            </ul>
                                                        </td>
                                                        <td> <span class="badge badge-light-success">Completed</span>
                                                        </td>
                                                        <td>
                                                            <button class="btn badge-light-warning">Medium</button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="dt-select"><input aria-label="Select row"
                                                                class="dt-select-checkbox" type="checkbox"></td>
                                                        <td class="sorting_1">Disaster Recovery</td>
                                                        <td
                                                            class="[@media(max-width:1485px)_and_(min-width:1200px)]:hidden">
                                                            <span>Create and evaluate backup strategies.</span>
                                                        </td>
                                                        <td>20 Feb,2018</td>
                                                        <td>
                                                            <ul class="common-f-start">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Xander Wilde"
                                                                    style="position: relative;">
                                                                    <div class="common-circle bg-lighter-secondary">X
                                                                    </div>
                                                                </li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Charles Rodriguez"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/dashboard-11/user/5.jpg"
                                                                        alt="user"></li>
                                                            </ul>
                                                        </td>
                                                        <td> <span class="badge badge-light-warning">Pending</span>
                                                        </td>
                                                        <td>
                                                            <button class="btn badge-light-danger">High</button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="dt-select"><input aria-label="Select row"
                                                                class="dt-select-checkbox" type="checkbox"></td>
                                                        <td class="sorting_1">Email Configuration</td>
                                                        <td
                                                            class="[@media(max-width:1485px)_and_(min-width:1200px)]:hidden">
                                                            <span>Create and manage email accounts</span>
                                                        </td>
                                                        <td>20 Apr,2017</td>
                                                        <td>
                                                            <ul class="common-f-start">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Jenny Wilson"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/dashboard/user/2.jpg"
                                                                        alt="user"></li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Olivia Gor"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/dashboard/user/13.jpg"
                                                                        alt="user"></li>
                                                            </ul>
                                                        </td>
                                                        <td> <span class="badge badge-light-primary">In Progress</span>
                                                        </td>
                                                        <td>
                                                            <button class="btn badge-light-primary">Low</button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="dt-select"><input aria-label="Select row"
                                                                class="dt-select-checkbox" type="checkbox"></td>
                                                        <td class="sorting_1">Handle Social Media</td>
                                                        <td
                                                            class="[@media(max-width:1485px)_and_(min-width:1200px)]:hidden">
                                                            <span> Keep an eye on and update the company's social media
                                                                accounts</span>
                                                        </td>
                                                        <td>20 Nov,2021</td>
                                                        <td>
                                                            <ul class="common-f-start">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Sarah Wilson"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/dashboard-11/user/7.jpg"
                                                                        alt="user"></li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Jessica Anderson"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/dashboard-11/user/8.jpg"
                                                                        alt="user"></li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Emily Park"
                                                                    style="position: relative;">
                                                                    <div class="common-circle bg-lighter-warning">E
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                        <td> <span class="badge badge-light-success">Completed</span>
                                                        </td>
                                                        <td>
                                                            <button class="btn badge-light-warning">Medium</button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="dt-select"><input aria-label="Select row"
                                                                class="dt-select-checkbox" type="checkbox"></td>
                                                        <td class="sorting_1">Market Analysis</td>
                                                        <td
                                                            class="[@media(max-width:1485px)_and_(min-width:1200px)]:hidden">
                                                            <span>Compile and evaluate market trends for the
                                                                industry.</span>
                                                        </td>
                                                        <td>09 Dec,2018</td>
                                                        <td>
                                                            <ul class="common-f-start">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Levine Raven"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/dashboard-11/user/2.jpg"
                                                                        alt="user"></li>
                                                            </ul>
                                                        </td>
                                                        <td> <span class="badge badge-light-success">Completed</span>
                                                        </td>
                                                        <td>
                                                            <button class="btn badge-light-danger">High</button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="dt-select"><input aria-label="Select row"
                                                                class="dt-select-checkbox" type="checkbox"></td>
                                                        <td class="sorting_1">Monitor Inventory</td>
                                                        <td
                                                            class="[@media(max-width:1485px)_and_(min-width:1200px)]:hidden">
                                                            <span>Track and reorder office supplies as needed</span>
                                                        </td>
                                                        <td>18 Mar,2022</td>
                                                        <td>
                                                            <ul class="common-f-start">
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Davis Jone"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/dashboard-11/user/12.jpg"
                                                                        alt="user"></li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Jessica Anderson"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/dashboard-9/user/2.png"
                                                                        alt="user"></li>
                                                                <li data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    data-tooltip="Dashiell Wolfe"
                                                                    style="position: relative;"><img
                                                                        class="common-circle"
                                                                        src="../assets/images/dashboard-9/user/5.png"
                                                                        alt="user"></li>
                                                            </ul>
                                                        </td>
                                                        <td> <span class="badge badge-light-secondary">On Hold</span>
                                                        </td>
                                                        <td>
                                                            <button class="btn badge-light-warning">Medium</button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <tfoot></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="dt-layout-row">
                                        <div class="dt-layout-cell dt-start ">
                                            <div class="dt-info" aria-live="polite" id="main-task-table_info"
                                                role="status">Showing 1 to 10 of 20 entries</div>
                                        </div>
                                        <div class="dt-layout-cell dt-end ">
                                            <div class="dt-paging paging_full_numbers"><button
                                                    class="dt-paging-button disabled first" role="link"
                                                    type="button" aria-controls="main-task-table"
                                                    aria-disabled="true" aria-label="First" data-dt-idx="first"
                                                    tabindex="-1">«</button><button
                                                    class="dt-paging-button disabled previous" role="link"
                                                    type="button" aria-controls="main-task-table"
                                                    aria-disabled="true" aria-label="Previous" data-dt-idx="previous"
                                                    tabindex="-1">‹</button><button class="dt-paging-button current"
                                                    role="link" type="button" aria-controls="main-task-table"
                                                    aria-current="page" data-dt-idx="0"
                                                    tabindex="0">1</button><button class="dt-paging-button"
                                                    role="link" type="button" aria-controls="main-task-table"
                                                    data-dt-idx="1" tabindex="0">2</button><button
                                                    class="dt-paging-button next" role="link" type="button"
                                                    aria-controls="main-task-table" aria-label="Next"
                                                    data-dt-idx="next" tabindex="0">›</button><button
                                                    class="dt-paging-button last" role="link" type="button"
                                                    aria-controls="main-task-table" aria-label="Last"
                                                    data-dt-idx="last" tabindex="0">»</button></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- New task modal                                       -->
        <div class="modal fade modal-bookmark" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content custom-input">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add Task</h5>
                        <button class="btn-close" type="button" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form class="form-bookmark needs-validation" id="bookmark-form" novalidate="">
                            <div class="grid grid-cols-12 card-gap">
                                <div class="col-span-12 mb-3">
                                    <label class="form-label" for="task-title">Task Name</label>
                                    <input class="form-control" id="task-title" type="text" required=""
                                        autocomplete="off" placeholder="Enter your task name">
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter a task name.</div>
                                </div>
                                <div class="col-span-12 mb-3">
                                    <label class="form-label" for="validationTextarea">Task Details</label>
                                    <textarea class="form-control" id="validationTextarea" placeholder="Enter your task details..." autocomplete="off"
                                        required="">  </textarea>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter a description.</div>
                                </div>
                                <div class="col-span-6 md:col-span-12 mb-3">
                                    <label class="form-label" for="validationTextarea">Task Due Date</label>
                                    <input class="datepicker-here form-control" type="text" data-language="en"
                                        placeholder="Date" required="">
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select a task due date.</div>
                                </div>
                                <div class="col-span-6 md:col-span-12 mb-3">
                                    <label class="form-label" for="validationTextarea">Task Due Time</label>
                                    <select class="form-control">
                                        <option>7:00 am</option>
                                        <option>7:30 am</option>
                                        <option>8:00 am</option>
                                        <option>8:30 am</option>
                                        <option>9:00 am</option>
                                        <option>9:30 am</option>
                                        <option>10:00 am</option>
                                        <option>10:30 am</option>
                                        <option>11:00 am</option>
                                        <option>11:30 am</option>
                                        <option>12:00 pm</option>
                                        <option>12:30 pm</option>
                                        <option>1:00 pm</option>
                                        <option>2:00 pm</option>
                                        <option>3:00 pm</option>
                                        <option>4:00 pm</option>
                                        <option>5:00 pm</option>
                                        <option>6:00 pm</option>
                                    </select>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select a task due date.</div>
                                </div>
                                <div class="col-span-12 mb-3">
                                    <label class="form-label">Assign To</label>
                                    <select class="selectpicker search-picker" multiple="" aria-label="assign to"
                                        data-live-search="true" required="" style="display: none;">
                                        <option value="1">Gabriela Wright</option>
                                        <option value="2">Chase Russo</option>
                                        <option value="3">Ryland House</option>
                                        <option value="4">Fabian Leonard</option>
                                        <option value="5">Layne Hayden</option>
                                        <option value="6">Clare Truong</option>
                                        <option value="7">Shiloh Turner</option>
                                        <option value="8">Miller Dickerson</option>
                                        <option value="9">Jaylee Rios</option>
                                        <option value="10">Anna Sandoval</option>
                                        <option value="11">Gracie Ryan</option>
                                        <option value="12">Zayne Olson</option>
                                    </select>
                                    <div class="custom-dropdown"><button type="button"
                                            class="dropdown-toggle"></button>
                                        <div class="dropdown-menu"><input type="text" class="dropdown-search"
                                                placeholder="Search...">
                                            <ul class="dropdown-list">
                                                <li class="dropdown-item" data-value="1">Gabriela Wright</li>
                                                <li class="dropdown-item" data-value="2">Chase Russo</li>
                                                <li class="dropdown-item" data-value="3">Ryland House</li>
                                                <li class="dropdown-item" data-value="4">Fabian Leonard</li>
                                                <li class="dropdown-item" data-value="5">Layne Hayden</li>
                                                <li class="dropdown-item" data-value="6">Clare Truong</li>
                                                <li class="dropdown-item" data-value="7">Shiloh Turner</li>
                                                <li class="dropdown-item" data-value="8">Miller Dickerson</li>
                                                <li class="dropdown-item" data-value="9">Jaylee Rios</li>
                                                <li class="dropdown-item" data-value="10">Anna Sandoval</li>
                                                <li class="dropdown-item" data-value="11">Gracie Ryan</li>
                                                <li class="dropdown-item" data-value="12">Zayne Olson</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select your assign user.</div>
                                </div>
                                <div class="col-span-6 md:col-span-12 mb-3">
                                    <label class="form-label" for="validationSelectStatus">Task Status</label>
                                    <select class="form-select" id="validationSelectStatus" required="">
                                        <option value="" disabled="" selected="">Select Status</option>
                                        <option value="1">Pending</option>
                                        <option value="2">In Progress</option>
                                        <option value="3">On Hold</option>
                                        <option value="4">Completed</option>
                                    </select>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select your task status.</div>
                                </div>
                                <div class="col-span-6 md:col-span-12 mb-3">
                                    <label class="form-label" for="validationSelectImportance">Task Importance</label>
                                    <select class="form-select" id="validationSelectImportance" required="">
                                        <option value="" disabled="" selected="">Select Importance
                                        </option>
                                        <option value="1">Low</option>
                                        <option value="2">Medium</option>
                                        <option value="3">High</option>
                                    </select>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select your task importance.</div>
                                </div>
                                <div class="col-span-12">
                                    <label class="form-label" for="formFileMultiple">Attach Files</label>
                                    <input class="form-control" id="formFileMultiple" type="file" multiple=""
                                        required="">
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select your files.</div>
                                </div>
                            </div>
                            <input id="index_var" type="hidden" value="6">
                            <button class="btn btn-secondary me-2 text-white" id="Bookmark"
                                onclick="submitBookMark()" type="submit">Save</button>
                            <button class="btn btn-primary text-white" type="button"
                                data-bs-dismiss="modal">Cancel</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
