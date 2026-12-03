  <!-- user profile first-style start-->
  <div class="col-span-12">
      <div class="card hovercard text-center common-user-image">
          <div>
              <div class="user-image">
                  <div class="avatar">
                      <div class="common-align">
                          <div><img id="output" src="{{ $customer->getFirstMediaUrl('logo') }}" alt="Profile Image"
                                  style="width: 100px; height: 100px; object-fit: contain;">
                              <div class="icon-wrapper" id="cancelButton"><i class="icofont icofont-error"></i></div>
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

  <div class="col-span-12">
      <div class="card">
          <div class="card-body">
              <ul class="flex justify-between">
                  <li class="nav-item">
                      <a href="{{ route('dashboard.customers.show', $customer) }}" class="tab-link active"
                          data-tabfilter="1">
                          <div class="product-tab-content">
                              <h6>Users</h6>
                          </div>
                      </a>
                  </li>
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
                              <h6>Recent Activity</h6>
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
