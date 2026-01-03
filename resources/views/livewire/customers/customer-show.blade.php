<div class="container">
    <div class="user-profile">
        <div class="grid grid-cols-12 card-gap">
            <!-- user profile first-style start-->
            <div class="col-span-12">
                <div class="card hovercard text-center common-user-image">
                    <div>
                        <div class="user-image">
                            <div class="avatar">
                                <div class="common-align">
                                    <div><img id="output" src="{{ $customer->getFirstMediaUrl('logo') }}"
                                            alt="Profile Image">
                                        <div class="icon-wrapper" id="cancelButton"><i
                                                class="icofont icofont-error"></i></div>
                                        <div class="icon-wrapper"><i class="icofont icofont-pencil-alt-5"></i></div>
                                    </div>
                                    <div class="user-designation"><a target="_blank" href=""
                                            class="font-primary">{{ $customer->name }}</a>
                                        <div class="desc">Designer</div>
                                    </div>
                                </div>
                                <div class="follow">
                                    <div>
                                        <div class="follow-num counter font-primary" data-target="258690">10</div>
                                        <span>Users</span>
                                    </div>
                                    <div>
                                        <div class="follow-num counter font-primary" data-target="659887">659887</div>
                                        <span>Applicants</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- user profile first-style end-->
            <div class="col-span-12">
                <div class="card user-bio">
                    <div class="card-body">
                        <div class="grid grid-cols-12 gap-3">

                            <div class="col-span-3 lg:col-span-4 md:col-span-6 sm:col-span-12">
                                <div class="ttl-info text-start">
                                    <h6><i class="fa-solid fa-envelope pe-2"></i>&nbsp;Email</h6>
                                    <span>{{ $customer->email }}</span>
                                </div>
                            </div>
                            <div class="col-span-3 lg:col-span-4 md:col-span-6 sm:col-span-12">
                                <div class="ttl-info text-start">
                                    <h6><i class="fa-solid fa-calendar-days pe-2"></i>Website</h6><span>
                                        {{ $customer->website }}</span>
                                </div>
                            </div>
                            <div class="col-span-3 lg:col-span-4 md:col-span-6 sm:col-span-12">
                                <div class="ttl-info text-start">
                                    <h6><i class="fa-solid fa-phone pe-2"></i>Contact Us</h6><span>
                                        {{ $customer->phone }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-span-3 lg:col-span-4 md:col-span-6 sm:col-span-12">
                                <div class="ttl-info text-start pb-0">
                                    <h6><i class="fa-solid fa-location-arrow pe-2"></i>Location</h6><span>
                                        {{ $customer->address }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- user profile menu start-->
            <div class="col-span-12">
                <div class="grid grid-cols-12 card-gap scope-bottom-wrapper user-profile-wrapper tabs">
                    <div class="col-span-3 xxl:col-span-4 xl:col-span-12 box-col-4">
                        <div class="card">
                            <div class="card-body">
                                <ul class="sidebar-left-icons nav tab-links">
                                    <li class="nav-item"><a class="tab-link active" data-tabfilter="1">
                                            <div class="nav-rounded">
                                                <div class="product-icons"><i class="fa-solid fa-timeline"></i></div>
                                            </div>
                                            <div class="product-tab-content">
                                                <h6>Recent Activity</h6>
                                            </div>
                                        </a></li>
                                    <li class="nav-item"><a class="tab-link" data-tabfilter="2">
                                            <div class="nav-rounded">
                                                <div class="product-icons"><i class="fa-solid fa-list-check"></i>
                                                </div>
                                            </div>
                                            <div class="product-tab-content">
                                                <h6>Tasks</h6>
                                            </div>
                                        </a></li>
                                    <li class="nav-item"><a class="tab-link" data-tabfilter="3">
                                            <div class="nav-rounded">
                                                <div class="product-icons"><i class="fa-regular fa-bell"></i></div>
                                            </div>
                                            <div class="product-tab-content">
                                                <h6>Users</h6>
                                            </div>
                                        </a></li>
                                    <li class="nav-item"><a class="tab-link" data-tabfilter="4">
                                            <div class="nav-rounded">
                                                <div class="product-icons"><i class="fa-solid fa-gears"></i></div>
                                            </div>
                                            <div class="product-tab-content">
                                                <h6>Settings</h6>
                                            </div>
                                        </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-9 xxl:col-span-8 xl:col-span-12 box-col-8e">
                        <div class="grid grid-cols-12">
                            <div class="col-span-12">
                                <div class="tab-content">
                                    <div class="tab-pan fade active show" data-tabcontent="1">
                                        <div class="notification">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Recent Activity</h5>
                                                </div>
                                                <div class="card-body dark-timeline">
                                                    <ul>
                                                        <li class="flex">
                                                            <div class="activity-dot-primary"></div>
                                                            <div class="w-full ms-3">
                                                                <p class="flex justify-between mb-2"><span
                                                                        class="date-content light-background">12th Feb,
                                                                        2025 </span><span>Today</span></p>
                                                                <h6>Freelance Project Discussion<span
                                                                        class="dot-notification"></span></h6><span
                                                                    class="c-o-light">worked hard with the client to
                                                                    make sure the design reflects their objectives and
                                                                    brand identity.</span><span
                                                                    class="c-o-light">Optimised the website for quicker
                                                                    loads by implementing a responsive layout.</span>
                                                            </div>
                                                        </li>
                                                        <li class="flex">
                                                            <div class="activity-dot-warning"></div>
                                                            <div class="w-full ms-3">
                                                                <p class="flex justify-between mb-2"><span
                                                                        class="date-content light-background">12th Feb,
                                                                        2025 </span><span>02:00 PM</span></p>
                                                                <h6>Brand Collaboration<span
                                                                        class="dot-notification"></span></h6><span
                                                                    class="c-o-light">improved the user experience by
                                                                    using a sleek, contemporary style that matches the
                                                                    brand's urban, smart look.</span><span
                                                                    class="c-o-light">Multimedia components, including
                                                                    infographic and films, were used to improve user
                                                                    interaction and communicate the campaign's
                                                                    impact.</span>
                                                                <div class="recent-images">
                                                                    <ul>
                                                                        <li>
                                                                            <div class="recent-img-wrap"><img
                                                                                    src="../assets/images/dashboard-2/order/sub-product/4.png"
                                                                                    alt="chair"></div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="recent-img-wrap"><img
                                                                                    src="../assets/images/dashboard-2/order/sub-product/8.png"
                                                                                    alt="neckless"></div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="recent-img-wrap"><img
                                                                                    src="../assets/images/dashboard-2/order/sub-product/11.png"
                                                                                    alt="slipper"></div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="recent-img-wrap"><img
                                                                                    src="../assets/images/dashboard-2/order/sub-product/7.png"
                                                                                    alt="earings"></div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="recent-img-wrap"><img
                                                                                    src="../assets/images/dashboard-2/order/sub-product/3.png"
                                                                                    alt="men t-shirt"></div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="recent-img-wrap"><img
                                                                                    src="../assets/images/dashboard-2/order/sub-product/9.png"
                                                                                    alt="men shorts"></div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <li class="flex">
                                                            <div class="activity-dot-primary"></div>
                                                            <div class="w-full ms-3">
                                                                <p class="flex justify-between mb-2"><span
                                                                        class="date-content light-background">08th Feb,
                                                                        2025 </span><span>5 days ago</span></p>
                                                                <h6>Review of Project and Milestones<span
                                                                        class="dot-notification"></span></h6><span
                                                                    class="c-o-light">Having the objective of
                                                                    developing an aesthetically attractive and intuitive
                                                                    e-commerce platform for "Multikart and
                                                                    Fastkart."</span><span class="c-o-light">This
                                                                    entails being aware of the target market, the
                                                                    brand's goal, and the particular features that the
                                                                    website must have.</span>
                                                            </div>
                                                        </li>
                                                        <li class="flex">
                                                            <div class="activity-dot-warning"></div>
                                                            <div class="w-full ms-3">
                                                                <p class="flex justify-between mb-2"><span
                                                                        class="date-content light-background">05th Feb,
                                                                        2025 </span><span>8 days ago</span></p>
                                                                <h6>Wireframing Designs<span
                                                                        class="dot-notification"></span></h6><span
                                                                    class="c-o-light mb-1">Any type of group project
                                                                    could have a central idea. Transfer information
                                                                    using the theme so that members of your team can
                                                                    comprehend it.</span>
                                                                <div class="project-teammate">
                                                                    <ul class="common-f-start">
                                                                        <li data-bs-toggle="tooltip"
                                                                            data-bs-placement="top"
                                                                            data-tooltip="Sarah Wilson"
                                                                            style="position: relative;"><img
                                                                                class="common-circle"
                                                                                src="../assets/images/dashboard-11/user/11.jpg"
                                                                                alt="user"></li>
                                                                        <li data-bs-toggle="tooltip"
                                                                            data-bs-placement="top"
                                                                            data-tooltip="Richard Taylor"
                                                                            style="position: relative;"><img
                                                                                class="common-circle"
                                                                                src="../assets/images/dashboard-11/user/9.jpg"
                                                                                alt="user"></li>
                                                                        <li data-bs-toggle="tooltip"
                                                                            data-bs-placement="top"
                                                                            data-tooltip="Manuel Gilmore"
                                                                            style="position: relative;">
                                                                            <div
                                                                                class="common-circle bg-lighter-secondary">
                                                                                M</div>
                                                                        </li>
                                                                        <li data-bs-toggle="tooltip"
                                                                            data-bs-placement="top"
                                                                            data-tooltip="Jessica Anderson"
                                                                            style="position: relative;"><img
                                                                                class="common-circle"
                                                                                src="../assets/images/dashboard-11/user/3.jpg"
                                                                                alt="user"></li>
                                                                        <li data-bs-toggle="tooltip"
                                                                            data-bs-placement="top"
                                                                            data-tooltip="9+ More"
                                                                            style="position: relative;">
                                                                            <div
                                                                                class="common-circle bg-lighter-primary">
                                                                                9+</div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pan fade" data-tabcontent="2">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Tasks</h5>
                                            </div>
                                            <div class="card-body projects-wrapper">
                                                <div class="grid grid-cols-12 gap-[24px]">
                                                    <div
                                                        class="col-span-4 xxl:col-span-6 md:col-span-12 box-col-6 xl-50">
                                                        <div class="progress-project-box">
                                                            <div class="list-box title-line-primary">
                                                                <div class="header-top"><span
                                                                        class="badge badge-light-primary">Pending</span>
                                                                    <p class="mb-0 c-o-light">
                                                                        <svg class="me-2">
                                                                            <use
                                                                                href="../assets/svg/icon-sprite.svg#vector-calendar">
                                                                            </use>
                                                                        </svg>06 Nov, 2025
                                                                    </p>
                                                                </div>
                                                                <div class="project-body">
                                                                    <div class="common-f-start"><img
                                                                            class="max-w-full"
                                                                            src="../assets/images/project/list/1.png"
                                                                            alt="dashboard">
                                                                        <div>
                                                                            <h6>CRM Dashboard</h6><span>Create a brand
                                                                                logo design for a mofi admin.</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="common-space">
                                                                        <p class="mb-0 c-o-light">Tasks</p>
                                                                        <span>40%</span>
                                                                    </div>
                                                                    <div class="progress">
                                                                        <div class="progress-bar bg-primary"
                                                                            style="width: 40%"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-span-4 xxl:col-span-6 md:col-span-12 box-col-6 xl-50">
                                                        <div class="progress-project-box">
                                                            <div class="list-box title-line-success">
                                                                <div class="header-top"><span
                                                                        class="badge badge-light-success">Completed</span>
                                                                    <p class="mb-0 c-o-light">
                                                                        <svg class="me-2">
                                                                            <use
                                                                                href="../assets/svg/icon-sprite.svg#vector-calendar">
                                                                            </use>
                                                                        </svg>10 Mar, 2025
                                                                    </p>
                                                                </div>
                                                                <div class="project-body">
                                                                    <div class="common-f-start"><img
                                                                            class="max-w-full"
                                                                            src="../assets/images/project/list/2.png"
                                                                            alt="application">
                                                                        <div>
                                                                            <h6>Chat Application</h6><span>Create a chat
                                                                                application for business messaging
                                                                                needs.</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="common-space">
                                                                        <p class="mb-0 c-o-light">Tasks</p>
                                                                        <span>100%</span>
                                                                    </div>
                                                                    <div class="progress">
                                                                        <div class="progress-bar bg-success"
                                                                            style="width: 100%"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-span-4 xxl:col-span-6 md:col-span-12 box-col-6 xl-50">
                                                        <div class="progress-project-box">
                                                            <div class="list-box title-line-primary">
                                                                <div class="header-top"><span
                                                                        class="badge badge-light-primary">Pending</span>
                                                                    <p class="mb-0 c-o-light">
                                                                        <svg class="me-2">
                                                                            <use
                                                                                href="../assets/svg/icon-sprite.svg#vector-calendar">
                                                                            </use>
                                                                        </svg>08 Nov, 2025
                                                                    </p>
                                                                </div>
                                                                <div class="project-body">
                                                                    <div class="common-f-start"><img
                                                                            class="max-w-full"
                                                                            src="../assets/images/project/list/8.png"
                                                                            alt="e-commerce web">
                                                                        <div>
                                                                            <h6>E-commerce Web</h6><span>E-commerce is
                                                                                focusing on optimizing.</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="common-space">
                                                                        <p class="mb-0 c-o-light">Tasks</p>
                                                                        <span>25%</span>
                                                                    </div>
                                                                    <div class="progress">
                                                                        <div class="progress-bar bg-primary"
                                                                            style="width: 25%"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-span-4 xxl:col-span-6 md:col-span-12 box-col-6 xl-50">
                                                        <div class="progress-project-box">
                                                            <div class="list-box title-line-success">
                                                                <div class="header-top"><span
                                                                        class="badge badge-light-success">Completed</span>
                                                                    <p class="mb-0 c-o-light">
                                                                        <svg class="me-2">
                                                                            <use
                                                                                href="../assets/svg/icon-sprite.svg#vector-calendar">
                                                                            </use>
                                                                        </svg>03 Sep, 2025
                                                                    </p>
                                                                </div>
                                                                <div class="project-body">
                                                                    <div class="common-f-start"><img
                                                                            class="max-w-full"
                                                                            src="../assets/images/project/list/11.png"
                                                                            alt="application">
                                                                        <div>
                                                                            <h6>Nursery App</h6><span>Correspondence and
                                                                                monitor your child's development.</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="common-space">
                                                                        <p class="mb-0 c-o-light">Tasks</p>
                                                                        <span>100%</span>
                                                                    </div>
                                                                    <div class="progress">
                                                                        <div class="progress-bar bg-success"
                                                                            style="width: 100%"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-span-4 xxl:col-span-6 md:col-span-12 box-col-6 xl-50">
                                                        <div class="progress-project-box">
                                                            <div class="list-box title-line-warning">
                                                                <div class="header-top"><span
                                                                        class="badge badge-light-warning">In
                                                                        Progress</span>
                                                                    <p class="mb-0 c-o-light">
                                                                        <svg class="me-2">
                                                                            <use
                                                                                href="../assets/svg/icon-sprite.svg#vector-calendar">
                                                                            </use>
                                                                        </svg>28 Nov, 2025
                                                                    </p>
                                                                </div>
                                                                <div class="project-body">
                                                                    <div class="common-f-start"><img
                                                                            class="max-w-full"
                                                                            src="../assets/images/project/list/12.png"
                                                                            alt="landing page">
                                                                        <div>
                                                                            <h6>Fish Mobile App</h6><span>Real-time
                                                                                tracking, and fishing advice.</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="common-space">
                                                                        <p class="mb-0 c-o-light">Tasks</p>
                                                                        <span>87%</span>
                                                                    </div>
                                                                    <div class="progress">
                                                                        <div class="progress-bar bg-warning"
                                                                            style="width: 87%"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-span-4 xxl:col-span-6 md:col-span-12 box-col-6 xl-50">
                                                        <div class="progress-project-box">
                                                            <div class="list-box title-line-success">
                                                                <div class="header-top"><span
                                                                        class="badge badge-light-success">Completed</span>
                                                                    <p class="mb-0 c-o-light">
                                                                        <svg class="me-2">
                                                                            <use
                                                                                href="../assets/svg/icon-sprite.svg#vector-calendar">
                                                                            </use>
                                                                        </svg>28 Jan, 2025
                                                                    </p>
                                                                </div>
                                                                <div class="project-body">
                                                                    <div class="common-f-start"><img
                                                                            class="max-w-full"
                                                                            src="../assets/images/project/list/10.png"
                                                                            alt="application">
                                                                        <div>
                                                                            <h6>Sales Management </h6><span>Precise
                                                                                objectives and deliver exceptional
                                                                                performance</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="common-space">
                                                                        <p class="mb-0 c-o-light">Tasks</p>
                                                                        <span>100%</span>
                                                                    </div>
                                                                    <div class="progress">
                                                                        <div class="progress-bar bg-success"
                                                                            style="width: 100%"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-span-4 xxl:col-span-6 md:col-span-12 box-col-6 xl-50">
                                                        <div class="progress-project-box">
                                                            <div class="list-box title-line-warning">
                                                                <div class="header-top"><span
                                                                        class="badge badge-light-warning">In
                                                                        Progress</span>
                                                                    <p class="mb-0 c-o-light">
                                                                        <svg class="me-2">
                                                                            <use
                                                                                href="../assets/svg/icon-sprite.svg#vector-calendar">
                                                                            </use>
                                                                        </svg>02 Feb, 2025
                                                                    </p>
                                                                </div>
                                                                <div class="project-body">
                                                                    <div class="common-f-start"><img
                                                                            class="max-w-full"
                                                                            src="../assets/images/project/list/9.png"
                                                                            alt="landing page">
                                                                        <div>
                                                                            <h6>NFT Website</h6><span>Explore our NFT
                                                                                marketplace to find digital
                                                                                assets.</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="common-space">
                                                                        <p class="mb-0 c-o-light">Tasks</p>
                                                                        <span>75%</span>
                                                                    </div>
                                                                    <div class="progress">
                                                                        <div class="progress-bar bg-warning"
                                                                            style="width: 75%"> </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-span-4 xxl:col-span-6 md:col-span-12 box-col-6 xl-50">
                                                        <div class="progress-project-box">
                                                            <div class="list-box title-line-success">
                                                                <div class="header-top"><span
                                                                        class="badge badge-light-success">Completed</span>
                                                                    <p class="mb-0 c-o-light">
                                                                        <svg class="me-2">
                                                                            <use
                                                                                href="../assets/svg/icon-sprite.svg#vector-calendar">
                                                                            </use>
                                                                        </svg>27 Oct, 2025
                                                                    </p>
                                                                </div>
                                                                <div class="project-body">
                                                                    <div class="common-f-start"><img
                                                                            class="max-w-full"
                                                                            src="../assets/images/project/list/7.png"
                                                                            alt="application">
                                                                        <div>
                                                                            <h6>Grocery App</h6><span>smooth purchasing
                                                                                journey and effective delivery
                                                                                options.</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="common-space">
                                                                        <p class="mb-0 c-o-light">Tasks</p>
                                                                        <span>100%</span>
                                                                    </div>
                                                                    <div class="progress">
                                                                        <div class="progress-bar bg-success"
                                                                            style="width: 100%"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-span-4 xxl:col-span-6 md:col-span-12 box-col-6 xl-50">
                                                        <div class="progress-project-box">
                                                            <div class="list-box title-line-primary">
                                                                <div class="header-top"><span
                                                                        class="badge badge-light-primary">Pending</span>
                                                                    <p class="mb-0 c-o-light">
                                                                        <svg class="me-2">
                                                                            <use
                                                                                href="../assets/svg/icon-sprite.svg#vector-calendar">
                                                                            </use>
                                                                        </svg>14 May, 2025
                                                                    </p>
                                                                </div>
                                                                <div class="project-body">
                                                                    <div class="common-f-start"><img
                                                                            class="max-w-full"
                                                                            src="../assets/images/project/list/6.png"
                                                                            alt="project">
                                                                        <div>
                                                                            <h6>Sales Project</h6><span>Create a chat
                                                                                application for business messaging
                                                                                needs.</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="common-space">
                                                                        <p class="mb-0 c-o-light">Tasks</p>
                                                                        <span>30%</span>
                                                                    </div>
                                                                    <div class="progress">
                                                                        <div class="progress-bar bg-primary"
                                                                            style="width: 30%"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pan fade" data-tabcontent="3">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Users</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="user-notifications">
                                                    <div class="card heading-space">

                                                        <table class="table dataTable"
                                                            aria-describedby="main-task-table_info">

                                                            <thead>
                                                                <tr role="row">
                                                                    <th>#</th>
                                                                    <th>{{ __('name') }}</th>
                                                                    <th>{{ __('email') }}</th>
                                                                    <th>{{ __('phone') }}</th>
                                                                    <th>{{ __('status') }}</th>
                                                                    <th>{{ __('actions') }}</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($this->customer->users as $index => $customer)
                                                                    <tr>
                                                                        <td>



                                                                        </td>

                                                                        <td>{{ $customer->name }}
                                                                        </td>
                                                                        <td>{{ $customer->email }}
                                                                        </td>
                                                                        <td>{{ $customer->phone }}
                                                                        </td>
                                                                        <td>{{ $customer->status }}
                                                                        </td>
                                                                        <td class="flex gap-2">
                                                                            <div wire:ignore>
                                                                                <a href="{{ route('dashboard.users.show', $customer) }}"
                                                                                    class="btn-icon font-success">
                                                                                    <i data-feather="eye"></i>
                                                                                </a>
                                                                            </div>

                                                                            <!-- Edit -->
                                                                            <div wire:ignore>
                                                                                <a wire:click="edit({{ $customer->id }})"
                                                                                    class="btn-icon font-info">
                                                                                    <i data-feather="edit"></i>
                                                                                </a>
                                                                            </div>

                                                                            <!-- Delete -->
                                                                            <div wire:ignore>
                                                                                <button
                                                                                    wire:click="confirmDelete({{ $customer->id }})"
                                                                                    class="btn-icon font-danger">
                                                                                    <i data-feather="trash-2"></i>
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
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pan fade" data-tabcontent="4">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Settings</h5>
                                            </div>
                                            <div class="card-body setting-wrapper">
                                                <div class="grid grid-cols-12 gap-3">
                                                    <div class="col-span-3 md:col-span-12">
                                                        <label class="form-label mb-0">Reminders</label>
                                                    </div>
                                                    <div class="col-span-9 sm:col-span-12">
                                                        <div class="form-check form-switch form-check-inline">
                                                            <input class="form-check-input switch-primary check-size"
                                                                type="checkbox" role="switch" checked="">
                                                            <p><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="feather feather-info">
                                                                    <circle cx="12" cy="12" r="10">
                                                                    </circle>
                                                                    <line x1="12" y1="16"
                                                                        x2="12" y2="12"></line>
                                                                    <line x1="12" y1="8"
                                                                        x2="12" y2="8"></line>
                                                                </svg>To stay on top of crucial tasks and deadlines, set
                                                                up alerts and notifications.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-12 gap-3">
                                                    <div class="col-span-3 md:col-span-12">
                                                        <label class="form-label mb-0">Select Language</label>
                                                    </div>
                                                    <div class="col-span-9 sm:col-span-12">
                                                        <select class="form-select">
                                                            <option selected="">Select your language</option>
                                                            <option value="1">English</option>
                                                            <option value="2">French</option>
                                                            <option value="3">Gujarati</option>
                                                            <option value="4">Hindi</option>
                                                            <option value="5">Japanese</option>
                                                            <option value="6">Marathi</option>
                                                            <option value="7">Russian</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-12 gap-3">
                                                    <div class="col-span-3 md:col-span-12">
                                                        <label class="form-label mb-0">Recent Activity </label>
                                                    </div>
                                                    <div class="col-span-9 md:col-span-12">
                                                        <div class="form-check form-switch form-check-inline">
                                                            <input class="form-check-input switch-primary check-size"
                                                                type="checkbox" role="switch">
                                                            <p><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="feather feather-info">
                                                                    <circle cx="12" cy="12" r="10">
                                                                    </circle>
                                                                    <line x1="12" y1="16"
                                                                        x2="12" y2="12"></line>
                                                                    <line x1="12" y1="8"
                                                                        x2="12" y2="8"></line>
                                                                </svg>See a history of your most recent platform
                                                                interactions and actions.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-12 gap-3">
                                                    <div class="col-span-3 md:col-span-12">
                                                        <label class="form-label mb-0">Two-factor
                                                            Authentications</label>
                                                    </div>
                                                    <div class="col-span-9 md:col-span-12">
                                                        <div class="form-check form-switch form-check-inline">
                                                            <input class="form-check-input switch-primary check-size"
                                                                type="checkbox" role="switch" checked="">
                                                            <p><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="feather feather-info">
                                                                    <circle cx="12" cy="12" r="10">
                                                                    </circle>
                                                                    <line x1="12" y1="16"
                                                                        x2="12" y2="12"></line>
                                                                    <line x1="12" y1="8"
                                                                        x2="12" y2="8"></line>
                                                                </svg>By enabling an extra step of verification during
                                                                login, you can improve account security.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-12 gap-3">
                                                    <div class="col-span-3 md:col-span-12">
                                                        <label class="form-label mb-0">Post Notifications</label>
                                                    </div>
                                                    <div class="col-span-9 md:col-span-12">
                                                        <div class="form-check form-switch form-check-inline">
                                                            <input class="form-check-input switch-primary check-size"
                                                                type="checkbox" role="switch" checked="">
                                                            <p><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="feather feather-info">
                                                                    <circle cx="12" cy="12" r="10">
                                                                    </circle>
                                                                    <line x1="12" y1="16"
                                                                        x2="12" y2="12"></line>
                                                                    <line x1="12" y1="8"
                                                                        x2="12" y2="8"></line>
                                                                </svg>Control and personalise the platform's alerts for
                                                                new content and updates.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-12 gap-3">
                                                    <div class="col-span-3 md:col-span-12">
                                                        <label class="form-label mb-0">Remove Accounts</label>
                                                    </div>
                                                    <div class="col-span-9 md:col-span-12">
                                                        <div class="form-check form-switch form-check-inline">
                                                            <input class="form-check-input switch-primary check-size"
                                                                type="checkbox" role="switch" checked="">
                                                            <p><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                    height="24" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="feather feather-info">
                                                                    <circle cx="12" cy="12" r="10">
                                                                    </circle>
                                                                    <line x1="12" y1="16"
                                                                        x2="12" y2="12"></line>
                                                                    <line x1="12" y1="8"
                                                                        x2="12" y2="8"></line>
                                                                </svg>Permanently remove your account and all related
                                                                information from the platform.</p>
                                                        </div>
                                                        <div class="common-flex mt-3"><a
                                                                class="btn button-light-danger disabled text-black"
                                                                href="#!" role="button">Disable Account</a><a
                                                                class="btn btn-danger text-white" href="#!"
                                                                role="button">Delete Account</a></div>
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
            <!-- user profile menu end-->
        </div>
    </div>
</div>
