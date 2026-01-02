  <div class="page-header">
      <div class="header-wrapper grid grid-cols-12 m-0">
          <form class="form-inline search-full col-auto" action="#" method="get">
              <div class="form-group w-full">
                  <div class="Typeahead Typeahead--twitterUsers">
                      <div class="u-posRelative">
                          <input class="demo-input Typeahead-input form-control-plaintext w-full" type="text"
                              placeholder="Search Anything Here..." name="q" title="" autofocus />
                          <div class="spinner-border Typeahead-spinner" role="status">
                              <span class="sr-only">Loading...</span>
                          </div>
                          <i class="close-search" data-feather="x"></i>
                      </div>
                      <div class="Typeahead-menu"></div>
                  </div>
              </div>
          </form>
          <div class="header-logo-wrapper hidden col-auto p-0 lg:block">
              <div class="logo-wrapper">
                  <a href="index.html"><img class="max-w-full h-auto for-light" src="../assets/images/logo/logo.png"
                          alt="" /><img class="max-w-full h-auto for-dark"
                          src="../assets/images/logo/logo_dark.png" alt="" /></a>
              </div>
              <div class="toggle-sidebar">
                  <i class="status_toggle middle sidebar-toggle" data-feather="align-center"></i>
              </div>
          </div>
          <div class="left-header col-span-5 xxl:col-span-6 xl:col-span-5 lg:col-span-4 md:col-span-3">

          </div>
          <div
              class="nav-right col-span-7 xxl:col-span-6 xl:col-span-7 md:col-span-11 float-right right-header p-0 ms-auto">
              <ul class="nav-menus">
                  <li class="language-nav">
                      <div class="translate_wrapper">
                          <div class="current_lang">
                              <div class="lang">
                                  <a href="{{ route('lang.switch', 'en') }}"
                                      class="px-4 py-1 rounded-full font-medium transition-colors duration-200
                            {{ app()->getLocale() === 'en' ? 'bg-primary text-white shadow' : 'bg-white text-gray-700 hover:bg-gray-200' }}">
                                      EN
                                  </a>

                                  <!-- Nepali -->
                                  <a href="{{ route('lang.switch', 'np') }}"
                                      class="px-4 py-1 rounded-full font-medium transition-colors duration-200
                            {{ app()->getLocale() === 'np' ? 'bg-primary text-white shadow' : 'bg-white text-primary hover:bg-gray-200' }}">
                                      नेपाली
                                  </a>
                              </div>
                          </div>

                      </div>
                  </li>
                  <li class="fullscreen-body">
                      <span><svg id="maximize-screen">
                              <use href="../assets/svg/icon-sprite.svg#full-screen"></use>
                          </svg></span>
                  </li>
                  <li class="profile-nav onhover-dropdown pe-0 py-0">
                      <div class="flex profile-media items-center">
                          <img class="-[10px]" src="../assets/images/dashboard/profile.png" alt="" />
                          <div class="grow w-[calc(100%_-_250px)]">
                              <span>{{ Auth::user()->name }}</span>
                              <p class="mb-0">
                                  {{ Auth::user()->getRoleNames()->first() }} <i
                                      class="align-middle fa-solid fa-angle-down"></i>
                              </p>
                          </div>
                      </div>
                      <ul class="profile-dropdown onhover-show-div">
                          <li> <a class="flex items-center" href="login.html"><svg xmlns="http://www.w3.org/2000/svg"
                                      width="24" height="24" viewBox="0 0 24 24" fill="none"
                                      stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round" class="feather feather-user">
                                      <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                      <circle cx="12" cy="7" r="4"></circle>
                                  </svg><span>Account </span></a></li>
                          <li>
                              <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" class="hidden">
                                  @csrf
                              </form>

                              <a class="flex items-center cursor-pointer" href="#"
                                  onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                  <i data-feather="log-in"></i>
                                  <span>Log out</span>
                              </a>
                          </li>
                      </ul>
                  </li>
              </ul>
          </div>
      </div>
  </div>
