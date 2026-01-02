<div class="sidebar-wrapper" data-sidebar-layout="stroke-svg">
    <div>
        <div class="logo-wrapper">
            <a href="index.html"><img class="max-w-full h-[50px] for-light" src="../assets/images/logo/logo.png"
                    alt="" style="height: 50px;" /><img class="max-w-full h-auto for-dark"
                    src="../assets/images/logo/logo_dark.png" alt="" /></a>
            <div class="back-btn"><i class="fa-solid fa-angle-left"></i></div>
            <div class="toggle-sidebar">
                <i class="status_toggle middle sidebar-toggle" data-feather="grid">
                </i>
            </div>
        </div>
        <div class="logo-icon-wrapper">
            <a href="dashboard"><img class="max-w-full h-auto" src="../assets/images/logo/logo-icon.png"
                    alt="" /></a>
        </div>
        <nav class="sidebar-main">
            <div class="left-arrow" id="left-arrow">
                <i data-feather="arrow-left"></i>
            </div>
            <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                    <li class="back-btn">
                        <a href="index.html"><img class="max-w-full h-auto" src="../assets/images/logo/logo-icon.png"
                                alt="" /></a>
                        <div class="mobile-back text-end">
                            <span>Back</span><i class="fa-solid fa-angle-right ps-2" aria-hidden="true"></i>
                        </div>
                    </li>
                    <li class="pin-title sidebar-main-title">
                        <div>
                            <h6>Pinned</h6>
                        </div>
                    </li>

                    @foreach ($sidebarMenu as $item)
                        {{-- HEADER --}}
                        @if (isset($item['header']))
                            <li class="sidebar-main-title">
                                <div>
                                    <h6>{{ __($item['header']) }}</h6>
                                </div>
                            </li>
                            @continue
                        @endif

                        <li class="sidebar-list {{ $item['active'] ? 'active' : '' }}">
                            <i class="fa-solid fa-thumbtack"></i>

                            <a class="sidebar-link sidebar-title {{ $item['active'] ? 'active' : '' }}"
                                href="{{ $item['route'] ? route($item['route']) : '#' }}">

                                <i data-feather="{{ $item['icon'] }}" class="sidebar-icon"></i>


                                <span>{{ __($item['text']) }}</span>
                            </a>


                            {{-- SUBMENU --}}
                            @if (!empty($item['submenu']))
                                <ul class="sidebar-submenu" style="{{ $item['active'] ? 'display:block' : '' }}">

                                    @foreach ($item['submenu'] as $sub)
                                        <li class="{{ $sub['active'] ? 'active' : '' }}">
                                            <a href="{{ route($sub['route']) }}">
                                                {{ __($sub['text']) }}
                                            </a>
                                        </li>
                                    @endforeach

                                </ul>
                            @endif
                        </li>
                    @endforeach


                </ul>
            </div>
            <div class="right-arrow" id="right-arrow">
                <i data-feather="arrow-right"></i>
            </div>
        </nav>
    </div>
</div>
