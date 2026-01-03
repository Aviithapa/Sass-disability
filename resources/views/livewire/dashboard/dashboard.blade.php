<div class="container default-dashboard mt-5">
    <div class="grid grid-cols-12 card-gap widget-grid">
        <div class="col-span-4 xxl:col-span-6 sm:col-span-12 box-col-6">
            <div class="card profile-box">
                <div class="card-body">
                    <div class="flex media-wrapper justify-between">
                        <div class="grow">
                            <div class="greeting-user">
                                <h2 class="font-semibold line-clamp-[1]">Welcome {{ Auth::user()->name }}!</h2>
                                <p class="line-clamp-[2]">Here whats happing in your account today</p>
                                <div class="whatsnew-btn"><a class="btn btn-outline-white" href="user-profile.html"
                                        target="_blank">View Profile</a></div>
                            </div>
                        </div>

                    </div>
                    <div class="cartoon"><img class="max-w-full h-auto" src="{{ asset('assets/svg/cartoon.svg') }}"
                            alt="Women Working With Laptop"></div>
                </div>
            </div>
        </div>
        <div class="col-span-8 xxl:col-span-6 xl:col-span-12 box-col-6 ord-md-2 ord-custom-2">
            <div class="grid grid-cols-12 card-gap">
                <div class="col-span-6 sm:col-span-12">
                    <div class="card widget-1">
                        <div class="card-body">
                            <div class="widget-content">
                                <div class="widget-round secondary">
                                    <div class="bg-round">
                                        <svg>
                                            <use href="../assets/svg/icon-sprite.svg#c-revenue"> </use>
                                        </svg>
                                        <svg class="half-circle svg-fill">
                                            <use href="../assets/svg/icon-sprite.svg#halfcircle"></use>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h4>$<span class="counter" data-target="45195">45,195</span></h4><span
                                        class="f-light">Revenue</span>
                                </div>
                            </div>
                            <div class="font-success font-medium [@media(max-width:1680px)]:!hidden"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="feather feather-trending-up bookmark-search me-1">
                                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                                    <polyline points="17 6 23 6 23 12"></polyline>
                                </svg><span class="txt-success">+50%</span></div>
                        </div>
                    </div>
                </div>
                <div class="col-span-6 sm:col-span-12">
                    <div class="card widget-1">
                        <div class="card-body">
                            <div class="widget-content">
                                <div class="widget-round success">
                                    <div class="bg-round">
                                        <svg>
                                            <use href="../assets/svg/icon-sprite.svg#c-customer"> </use>
                                        </svg>
                                        <svg class="half-circle svg-fill">
                                            <use href="../assets/svg/icon-sprite.svg#halfcircle"></use>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h4> <span class="counter" data-target="845">845</span>+</h4><span
                                        class="f-light">Customers</span>
                                </div>
                            </div>
                            <div class="font-danger font-medium [@media(max-width:1680px)]:!hidden"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="feather feather-trending-down bookmark-search me-1">
                                    <polyline points="23 18 13.5 8.5 8.5 13.5 1 6"></polyline>
                                    <polyline points="17 18 23 18 23 12"></polyline>
                                </svg><span class="txt-danger">-40%</span></div>
                        </div>
                    </div>
                </div>
                <div class="col-span-6 sm:col-span-12">
                    <div class="card widget-1">
                        <div class="card-body">
                            <div class="widget-content">
                                <div class="widget-round warning">
                                    <div class="bg-round">
                                        <svg>
                                            <use href="../assets/svg/icon-sprite.svg#c-profit"> </use>
                                        </svg>
                                        <svg class="half-circle svg-fill">
                                            <use href="../assets/svg/icon-sprite.svg#halfcircle"></use>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h4> <span class="counter" data-target="80">80</span>%</h4><span
                                        class="f-light">Profit</span>
                                </div>
                            </div>
                            <div class="font-danger font-medium [@media(max-width:1680px)]:!hidden"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="feather feather-trending-down bookmark-search me-1">
                                    <polyline points="23 18 13.5 8.5 8.5 13.5 1 6"></polyline>
                                    <polyline points="17 18 23 18 23 12"></polyline>
                                </svg><span class="txt-danger">-20%</span></div>
                        </div>
                    </div>
                </div>
                <div class="col-span-6 sm:col-span-12">
                    <div class="card widget-1">
                        <div class="card-body">
                            <div class="widget-content">
                                <div class="widget-round primary">
                                    <div class="bg-round">
                                        <svg class="fill-primary">
                                            <use href="../assets/svg/icon-sprite.svg#c-invoice"> </use>
                                        </svg>
                                        <svg class="half-circle svg-fill">
                                            <use href="../assets/svg/icon-sprite.svg#halfcircle"></use>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="counter" data-target="10905">10,905</h4><span class="f-light">Invoices
                                    </span>
                                </div>
                            </div>
                            <div class="font-success font-medium [@media(max-width:1680px)]:!hidden"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-trending-up bookmark-search me-1">
                                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                                    <polyline points="17 6 23 6 23 12"></polyline>
                                </svg><span class="txt-success">+50%</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
