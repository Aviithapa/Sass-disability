<div class="container default-dashboard mt-5">
    <div class="grid grid-cols-12 card-gap widget-grid">
        <div class="col-span-4 xxl:col-span-6 sm:col-span-12 box-col-6">
            <div class="card profile-box">
                <div class="card-body">
                    <div class="flex media-wrapper justify-between">
                        <div class="grow">
                            <div class="greeting-user">
                                <h2 class="font-semibold line-clamp-[1]">Welcome Emay Walter!</h2>
                                <p class="line-clamp-[2]">Here whats happing in your account today</p>
                                <div class="whatsnew-btn"><a class="btn btn-outline-white" href="user-profile.html"
                                        target="_blank">View Profile</a></div>
                            </div>
                        </div>
                        <div>
                            <div class="clockbox">
                                <svg id="clock" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600">
                                    <g id="face">
                                        <circle class="circle" cx="300" cy="300" r="253.9"></circle>
                                        <path class="hour-marks"
                                            d="M300.5 94V61M506 300.5h32M300.5 506v33M94 300.5H60M411.3 107.8l7.9-13.8M493 190.2l13-7.4M492.1 411.4l16.5 9.5M411 492.3l8.9 15.3M189 492.3l-9.2 15.9M107.7 411L93 419.5M107.5 189.3l-17.1-9.9M188.1 108.2l-9-15.6">
                                        </path>
                                        <circle class="mid-circle" cx="300" cy="300" r="16.2"></circle>
                                    </g>
                                    <g id="hour" style="transform: rotate(324.633deg);">
                                        <path class="hour-hand" d="M300.5 298V142"></path>
                                        <circle class="sizing-box" cx="300" cy="300" r="253.9"></circle>
                                    </g>
                                    <g id="minute" style="transform: rotate(298.4deg);">
                                        <path class="minute-hand" d="M300.5 298V67"> </path>
                                        <circle class="sizing-box" cx="300" cy="300" r="253.9"></circle>
                                    </g>
                                    <g id="second" style="transform: rotate(264deg);">
                                        <path class="second-hand" d="M300.5 350V55"></path>
                                        <circle class="sizing-box" cx="300" cy="300" r="253.9"> </circle>
                                    </g>
                                </svg>
                            </div>
                            <div class="badge f-10 p-0" id="txt">10:49 AM</div>
                        </div>
                    </div>
                    <div class="cartoon"><img class="max-w-full h-auto" src="{{ asset('assets/svg/cartoon.svg') }}"
                            alt="Women Working With Laptop"></div>
                </div>
            </div>
        </div>
        <div class="col-span-5 xxl:col-span-6 xl:col-span-12 box-col-6 ord-md-2 ord-custom-2">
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
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-trending-down bookmark-search me-1">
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
        <div
            class="col-span-3 xxl:col-span-4 xl:col-span-6 sm:col-span-12 ord-md-1 box-col-4 ord-xl-5 box-ord-5 ord-custom-1">
            <div class="card">
                <div class="card-header card-no-border pb-2">
                    <div class="header-top">
                        <h5>Visitors</h5>
                        <div class="card-header-right-icon">
                            <div class="dropdown icon-dropdown">
                                <button class="btn dropdown-toggle" id="visitorButton" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                        class="icon-more-alt"></i></button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="visitorButton"><a
                                        class="dropdown-item" href="#!">Today</a><a class="dropdown-item"
                                        href="#!">Tomorrow</a><a class="dropdown-item"
                                        href="#!">Yesterday</a></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body visitor-chart pt-0">
                    <div class="common-flex">
                        <h6><span class="counter" data-target="98736">98,736</span>K</h6>
                        <div class="flex">
                            <p class="[@media(max-width:1805px)]:!hidden">( <span
                                    class="txt-success font-medium me-1">+0.4%</span>Than last week)</p>
                        </div>
                    </div>
                    <div id="visitor_chart" style="min-height: 175px;">
                        <div id="apexchartscj92z0dp"
                            class="apexcharts-canvas apexchartscj92z0dp apexcharts-theme-light"
                            style="width: 226px; height: 160px;"><svg id="SvgjsSvg1643" width="226"
                                height="160" xmlns="http://www.w3.org/2000/svg" version="1.1"
                                xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev"
                                class="apexcharts-svg apexcharts-zoomable" xmlns:data="ApexChartsNS"
                                transform="translate(0, -18)" style="background: transparent;">
                                <foreignObject x="0" y="0" width="226" height="160">
                                    <div class="apexcharts-legend" xmlns="http://www.w3.org/1999/xhtml"
                                        style="max-height: 80px;"></div>
                                </foreignObject>
                                <rect id="SvgjsRect1648" width="0" height="0" x="0" y="0" rx="0"
                                    ry="0" opacity="1" stroke-width="0" stroke="none"
                                    stroke-dasharray="0" fill="#fefefe"></rect>
                                <g id="SvgjsG1722" class="apexcharts-yaxis" rel="0"
                                    transform="translate(-8, 0)">
                                    <g id="SvgjsG1723" class="apexcharts-yaxis-texts-g"></g>
                                </g>
                                <g id="SvgjsG1645" class="apexcharts-inner apexcharts-graphical"
                                    transform="translate(22, 30)">
                                    <defs id="SvgjsDefs1644">
                                        <clipPath id="gridRectMaskcj92z0dp">
                                            <rect id="SvgjsRect1650" width="201" height="86.11855039469401" x="-5"
                                                y="-8" rx="0" ry="0" opacity="1" stroke-width="0"
                                                stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                        </clipPath>
                                        <clipPath id="forecastMaskcj92z0dp"></clipPath>
                                        <clipPath id="nonForecastMaskcj92z0dp"></clipPath>
                                        <clipPath id="gridRectMarkerMaskcj92z0dp">
                                            <rect id="SvgjsRect1651" width="198" height="74.11855039469401" x="-2"
                                                y="-2" rx="0" ry="0" opacity="1" stroke-width="0"
                                                stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                        </clipPath>
                                        <linearGradient id="SvgjsLinearGradient1656" x1="0" y1="1"
                                            x2="1" y2="1">
                                            <stop id="SvgjsStop1657" stop-opacity="1" stop-color="#48a3d7"
                                                offset="0"></stop>
                                            <stop id="SvgjsStop1658" stop-opacity="1"
                                                stop-color="rgba(var(--theme-default),1)" offset="1"></stop>
                                        </linearGradient>
                                    </defs>
                                    <line id="SvgjsLine1649" x1="0" y1="0" x2="0"
                                        y2="70.11855039469401" stroke="#b6b6b6" stroke-dasharray="3"
                                        stroke-linecap="butt" class="apexcharts-xcrosshairs" x="0" y="0"
                                        width="1" height="70.11855039469401" fill="#b1b9c4" filter="none"
                                        fill-opacity="0.9" stroke-width="1"></line>
                                    <g id="SvgjsG1660" class="apexcharts-grid">
                                        <g id="SvgjsG1661" class="apexcharts-gridlines-horizontal"></g>
                                        <g id="SvgjsG1662" class="apexcharts-gridlines-vertical">
                                            <line id="SvgjsLine1664" x1="0" y1="0" x2="0"
                                                y2="70.11855039469401" stroke="rgba(var(--chart-dashed-border),1)"
                                                stroke-dasharray="3" stroke-linecap="butt"
                                                class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine1665" x1="16.166666666666668" y1="0"
                                                x2="16.166666666666668" y2="70.11855039469401"
                                                stroke="rgba(var(--chart-dashed-border),1)" stroke-dasharray="3"
                                                stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine1666" x1="32.333333333333336" y1="0"
                                                x2="32.333333333333336" y2="70.11855039469401"
                                                stroke="rgba(var(--chart-dashed-border),1)" stroke-dasharray="3"
                                                stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine1667" x1="48.5" y1="0" x2="48.5"
                                                y2="70.11855039469401" stroke="rgba(var(--chart-dashed-border),1)"
                                                stroke-dasharray="3" stroke-linecap="butt"
                                                class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine1668" x1="64.66666666666667" y1="0"
                                                x2="64.66666666666667" y2="70.11855039469401"
                                                stroke="rgba(var(--chart-dashed-border),1)" stroke-dasharray="3"
                                                stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine1669" x1="80.83333333333334" y1="0"
                                                x2="80.83333333333334" y2="70.11855039469401"
                                                stroke="rgba(var(--chart-dashed-border),1)" stroke-dasharray="3"
                                                stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine1670" x1="97.00000000000001" y1="0"
                                                x2="97.00000000000001" y2="70.11855039469401"
                                                stroke="rgba(var(--chart-dashed-border),1)" stroke-dasharray="3"
                                                stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine1671" x1="113.16666666666669" y1="0"
                                                x2="113.16666666666669" y2="70.11855039469401"
                                                stroke="rgba(var(--chart-dashed-border),1)" stroke-dasharray="3"
                                                stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine1672" x1="129.33333333333334" y1="0"
                                                x2="129.33333333333334" y2="70.11855039469401"
                                                stroke="rgba(var(--chart-dashed-border),1)" stroke-dasharray="3"
                                                stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine1673" x1="145.5" y1="0" x2="145.5"
                                                y2="70.11855039469401" stroke="rgba(var(--chart-dashed-border),1)"
                                                stroke-dasharray="3" stroke-linecap="butt"
                                                class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine1674" x1="161.66666666666666" y1="0"
                                                x2="161.66666666666666" y2="70.11855039469401"
                                                stroke="rgba(var(--chart-dashed-border),1)" stroke-dasharray="3"
                                                stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine1675" x1="177.83333333333331" y1="0"
                                                x2="177.83333333333331" y2="70.11855039469401"
                                                stroke="rgba(var(--chart-dashed-border),1)" stroke-dasharray="3"
                                                stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine1676" x1="193.99999999999997" y1="0"
                                                x2="193.99999999999997" y2="70.11855039469401"
                                                stroke="rgba(var(--chart-dashed-border),1)" stroke-dasharray="3"
                                                stroke-linecap="butt" class="apexcharts-gridline"></line>
                                        </g>
                                        <line id="SvgjsLine1678" x1="0" y1="70.11855039469401"
                                            x2="194" y2="70.11855039469401" stroke="transparent"
                                            stroke-dasharray="0" stroke-linecap="butt"></line>
                                        <line id="SvgjsLine1677" x1="0" y1="1" x2="0"
                                            y2="70.11855039469401" stroke="transparent" stroke-dasharray="0"
                                            stroke-linecap="butt"></line>
                                    </g>
                                    <g id="SvgjsG1663" class="apexcharts-grid-borders"></g>
                                    <g id="SvgjsG1652" class="apexcharts-line-series apexcharts-plot-series">
                                        <g id="SvgjsG1653" class="apexcharts-series" zIndex="0"
                                            seriesName="Growth" data:longestSeries="true" rel="1"
                                            data:realIndex="0">
                                            <path id="SvgjsPath1659"
                                                d="M 0 52.08806600748698C 5.658333333333332 52.08806600748698 10.508333333333333 20.03387154134115 16.166666666666664 20.03387154134115C 21.824999999999996 20.03387154134115 26.674999999999997 34.05758162027995 32.33333333333333 34.05758162027995C 37.99166666666666 34.05758162027995 42.84166666666667 10.016935770670578 48.5 10.016935770670578C 54.15833333333333 10.016935770670578 59.008333333333326 52.08806600748698 64.66666666666666 52.08806600748698C 70.32499999999999 52.08806600748698 75.175 42.07113023681641 80.83333333333333 42.07113023681641C 86.49166666666666 42.07113023681641 91.34166666666667 18.030484387207032 97 18.030484387207032C 102.65833333333333 18.030484387207032 107.50833333333333 26.044033003743493 113.16666666666666 26.044033003743493C 118.82499999999999 26.044033003743493 123.67499999999998 14.023710078938805 129.33333333333331 14.023710078938805C 134.99166666666665 14.023710078938805 139.84166666666667 38.06435592854818 145.5 38.06435592854818C 151.15833333333333 38.06435592854818 156.00833333333333 52.08806600748698 161.66666666666666 52.08806600748698C 167.325 52.08806600748698 172.17499999999998 54.0914531616211 177.83333333333331 54.0914531616211C 183.49166666666665 54.0914531616211 188.34166666666667 38.06435592854818 194 38.06435592854818"
                                                fill="none" fill-opacity="1"
                                                stroke="url(#SvgjsLinearGradient1656)" stroke-opacity="1"
                                                stroke-linecap="butt" stroke-width="3" stroke-dasharray="0"
                                                class="apexcharts-line" index="0"
                                                clip-path="url(#gridRectMaskcj92z0dp)"
                                                pathTo="M 0 52.08806600748698C 5.658333333333332 52.08806600748698 10.508333333333333 20.03387154134115 16.166666666666664 20.03387154134115C 21.824999999999996 20.03387154134115 26.674999999999997 34.05758162027995 32.33333333333333 34.05758162027995C 37.99166666666666 34.05758162027995 42.84166666666667 10.016935770670578 48.5 10.016935770670578C 54.15833333333333 10.016935770670578 59.008333333333326 52.08806600748698 64.66666666666666 52.08806600748698C 70.32499999999999 52.08806600748698 75.175 42.07113023681641 80.83333333333333 42.07113023681641C 86.49166666666666 42.07113023681641 91.34166666666667 18.030484387207032 97 18.030484387207032C 102.65833333333333 18.030484387207032 107.50833333333333 26.044033003743493 113.16666666666666 26.044033003743493C 118.82499999999999 26.044033003743493 123.67499999999998 14.023710078938805 129.33333333333331 14.023710078938805C 134.99166666666665 14.023710078938805 139.84166666666667 38.06435592854818 145.5 38.06435592854818C 151.15833333333333 38.06435592854818 156.00833333333333 52.08806600748698 161.66666666666666 52.08806600748698C 167.325 52.08806600748698 172.17499999999998 54.0914531616211 177.83333333333331 54.0914531616211C 183.49166666666665 54.0914531616211 188.34166666666667 38.06435592854818 194 38.06435592854818"
                                                pathFrom="M -1 70.11855039469401 L -1 70.11855039469401 L 16.166666666666664 70.11855039469401 L 32.33333333333333 70.11855039469401 L 48.5 70.11855039469401 L 64.66666666666666 70.11855039469401 L 80.83333333333333 70.11855039469401 L 97 70.11855039469401 L 113.16666666666666 70.11855039469401 L 129.33333333333331 70.11855039469401 L 145.5 70.11855039469401 L 161.66666666666666 70.11855039469401 L 177.83333333333331 70.11855039469401 L 194 70.11855039469401"
                                                fill-rule="evenodd"></path>
                                            <g id="SvgjsG1654"
                                                class="apexcharts-series-markers-wrap apexcharts-hidden-element-shown"
                                                data:realIndex="0">
                                                <g class="apexcharts-series-markers">
                                                    <circle id="SvgjsCircle1727" r="0" cx="0" cy="0"
                                                        class="apexcharts-marker wpoyho8a8i no-pointer-events"
                                                        stroke="#ffffff" fill="#7366ff" fill-opacity="1"
                                                        stroke-width="2" stroke-opacity="0.9"
                                                        default-marker-size="0"></circle>
                                                </g>
                                            </g>
                                        </g>
                                        <g id="SvgjsG1655" class="apexcharts-datalabels" data:realIndex="0"></g>
                                    </g>
                                    <line id="SvgjsLine1679" x1="0" y1="0" x2="194"
                                        y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1"
                                        stroke-linecap="butt" class="apexcharts-ycrosshairs"></line>
                                    <line id="SvgjsLine1680" x1="0" y1="0" x2="194"
                                        y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt"
                                        class="apexcharts-ycrosshairs-hidden"></line>
                                    <g id="SvgjsG1681" class="apexcharts-xaxis" transform="translate(0, 0)">
                                        <g id="SvgjsG1682" class="apexcharts-xaxis-texts-g"
                                            transform="translate(0, -10)"><text id="SvgjsText1684"
                                                font-family="Rubik, sans-serif" x="0" y="93.11855039469401"
                                                text-anchor="end" dominant-baseline="auto" font-size="12px"
                                                font-weight="500" fill="#8d8d8d"
                                                class="apexcharts-text apexcharts-xaxis-label "
                                                style="font-family: Rubik, sans-serif;"
                                                transform="rotate(-45 1 88.1185531616211)">
                                                <tspan id="SvgjsTspan1685">0</tspan>
                                                <title>0</title>
                                            </text><text id="SvgjsText1687" font-family="Rubik, sans-serif"
                                                x="16.166666666666664" y="93.11855039469401" text-anchor="end"
                                                dominant-baseline="auto" font-size="12px" font-weight="500"
                                                fill="#8d8d8d" class="apexcharts-text apexcharts-xaxis-label "
                                                style="font-family: Rubik, sans-serif;" transform="rotate(-45 1 -1)">
                                                <tspan id="SvgjsTspan1688"></tspan>
                                                <title></title>
                                            </text><text id="SvgjsText1690" font-family="Rubik, sans-serif"
                                                x="32.333333333333336" y="93.11855039469401" text-anchor="end"
                                                dominant-baseline="auto" font-size="12px" font-weight="500"
                                                fill="#8d8d8d" class="apexcharts-text apexcharts-xaxis-label "
                                                style="font-family: Rubik, sans-serif;"
                                                transform="rotate(-45 33.33333206176758 88.1185531616211)">
                                                <tspan id="SvgjsTspan1691">10k</tspan>
                                                <title>10k</title>
                                            </text><text id="SvgjsText1693" font-family="Rubik, sans-serif"
                                                x="48.50000000000001" y="93.11855039469401" text-anchor="end"
                                                dominant-baseline="auto" font-size="12px" font-weight="500"
                                                fill="#8d8d8d" class="apexcharts-text apexcharts-xaxis-label "
                                                style="font-family: Rubik, sans-serif;" transform="rotate(-45 1 -1)">
                                                <tspan id="SvgjsTspan1694"></tspan>
                                                <title></title>
                                            </text><text id="SvgjsText1696" font-family="Rubik, sans-serif"
                                                x="64.66666666666669" y="93.11855039469401" text-anchor="end"
                                                dominant-baseline="auto" font-size="12px" font-weight="500"
                                                fill="#8d8d8d" class="apexcharts-text apexcharts-xaxis-label "
                                                style="font-family: Rubik, sans-serif;"
                                                transform="rotate(-45 65.66666412353516 88.1185531616211)">
                                                <tspan id="SvgjsTspan1697">20k</tspan>
                                                <title>20k</title>
                                            </text><text id="SvgjsText1699" font-family="Rubik, sans-serif"
                                                x="80.83333333333336" y="93.11855039469401" text-anchor="end"
                                                dominant-baseline="auto" font-size="12px" font-weight="500"
                                                fill="#8d8d8d" class="apexcharts-text apexcharts-xaxis-label "
                                                style="font-family: Rubik, sans-serif;" transform="rotate(-45 1 -1)">
                                                <tspan id="SvgjsTspan1700"></tspan>
                                                <title></title>
                                            </text><text id="SvgjsText1702" font-family="Rubik, sans-serif"
                                                x="97.00000000000003" y="93.11855039469401" text-anchor="end"
                                                dominant-baseline="auto" font-size="12px" font-weight="500"
                                                fill="#8d8d8d" class="apexcharts-text apexcharts-xaxis-label "
                                                style="font-family: Rubik, sans-serif;"
                                                transform="rotate(-45 98 88.1185531616211)">
                                                <tspan id="SvgjsTspan1703">30k</tspan>
                                                <title>30k</title>
                                            </text><text id="SvgjsText1705" font-family="Rubik, sans-serif"
                                                x="113.1666666666667" y="93.11855039469401" text-anchor="end"
                                                dominant-baseline="auto" font-size="12px" font-weight="500"
                                                fill="#8d8d8d" class="apexcharts-text apexcharts-xaxis-label "
                                                style="font-family: Rubik, sans-serif;" transform="rotate(-45 1 -1)">
                                                <tspan id="SvgjsTspan1706"></tspan>
                                                <title></title>
                                            </text><text id="SvgjsText1708" font-family="Rubik, sans-serif"
                                                x="129.33333333333334" y="93.11855039469401" text-anchor="end"
                                                dominant-baseline="auto" font-size="12px" font-weight="500"
                                                fill="#8d8d8d" class="apexcharts-text apexcharts-xaxis-label "
                                                style="font-family: Rubik, sans-serif;"
                                                transform="rotate(-45 130.3333282470703 88.1185531616211)">
                                                <tspan id="SvgjsTspan1709">40k</tspan>
                                                <title>40k</title>
                                            </text><text id="SvgjsText1711" font-family="Rubik, sans-serif" x="145.5"
                                                y="93.11855039469401" text-anchor="end" dominant-baseline="auto"
                                                font-size="12px" font-weight="500" fill="#8d8d8d"
                                                class="apexcharts-text apexcharts-xaxis-label "
                                                style="font-family: Rubik, sans-serif;" transform="rotate(-45 1 -1)">
                                                <tspan id="SvgjsTspan1712"></tspan>
                                                <title></title>
                                            </text><text id="SvgjsText1714" font-family="Rubik, sans-serif"
                                                x="161.66666666666666" y="93.11855039469401" text-anchor="end"
                                                dominant-baseline="auto" font-size="12px" font-weight="500"
                                                fill="#8d8d8d" class="apexcharts-text apexcharts-xaxis-label "
                                                style="font-family: Rubik, sans-serif;"
                                                transform="rotate(-45 162.6666717529297 88.1185531616211)">
                                                <tspan id="SvgjsTspan1715">50k</tspan>
                                                <title>50k</title>
                                            </text><text id="SvgjsText1717" font-family="Rubik, sans-serif"
                                                x="177.83333333333331" y="93.11855039469401" text-anchor="end"
                                                dominant-baseline="auto" font-size="12px" font-weight="500"
                                                fill="#8d8d8d" class="apexcharts-text apexcharts-xaxis-label "
                                                style="font-family: Rubik, sans-serif;" transform="rotate(-45 1 -1)">
                                                <tspan id="SvgjsTspan1718"></tspan>
                                                <title></title>
                                            </text><text id="SvgjsText1720" font-family="Rubik, sans-serif"
                                                x="193.99999999999997" y="93.11855039469401" text-anchor="end"
                                                dominant-baseline="auto" font-size="12px" font-weight="500"
                                                fill="#8d8d8d" class="apexcharts-text apexcharts-xaxis-label "
                                                style="font-family: Rubik, sans-serif;"
                                                transform="rotate(-45 195 88.1185531616211)">
                                                <tspan id="SvgjsTspan1721">60k</tspan>
                                                <title>60k</title>
                                            </text></g>
                                    </g>
                                    <g id="SvgjsG1724" class="apexcharts-yaxis-annotations"></g>
                                    <g id="SvgjsG1725" class="apexcharts-xaxis-annotations"></g>
                                    <g id="SvgjsG1726" class="apexcharts-point-annotations"></g>
                                    <rect id="SvgjsRect1728" width="0" height="0" x="0" y="0"
                                        rx="0" ry="0" opacity="1" stroke-width="0"
                                        stroke="none" stroke-dasharray="0" fill="#fefefe"
                                        class="apexcharts-zoom-rect"></rect>
                                    <rect id="SvgjsRect1729" width="0" height="0" x="0" y="0"
                                        rx="0" ry="0" opacity="1" stroke-width="0"
                                        stroke="none" stroke-dasharray="0" fill="#fefefe"
                                        class="apexcharts-selection-rect"></rect>
                                </g>
                            </svg>
                            <div class="apexcharts-tooltip apexcharts-theme-light">
                                <div class="apexcharts-tooltip-title"
                                    style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"></div>
                                <div class="apexcharts-tooltip-series-group" style="order: 1;"><span
                                        class="apexcharts-tooltip-marker"
                                        style="background-color: rgb(115, 102, 255);"></span>
                                    <div class="apexcharts-tooltip-text"
                                        style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">
                                        <div class="apexcharts-tooltip-y-group"><span
                                                class="apexcharts-tooltip-text-y-label"></span><span
                                                class="apexcharts-tooltip-text-y-value"></span></div>
                                        <div class="apexcharts-tooltip-goals-group"><span
                                                class="apexcharts-tooltip-text-goals-label"></span><span
                                                class="apexcharts-tooltip-text-goals-value"></span></div>
                                        <div class="apexcharts-tooltip-z-group"><span
                                                class="apexcharts-tooltip-text-z-label"></span><span
                                                class="apexcharts-tooltip-text-z-value"></span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="apexcharts-xaxistooltip apexcharts-xaxistooltip-bottom apexcharts-theme-light">
                                <div class="apexcharts-xaxistooltip-text"
                                    style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"></div>
                            </div>
                            <div
                                class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light">
                                <div class="apexcharts-yaxistooltip-text"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
