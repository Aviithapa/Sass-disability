<div class="container">
    <div class="edit-profile">
        <div class="grid grid-cols-12 card-gap">
            <div class="col-span-4 xl:col-span-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">My Profile</h5>
                        <div class="card-options"><a class="card-options-collapse" href="#"
                                data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                    class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-body">
                        <div class="grid mb-2">
                            <div class="profile-title">
                                <div class="flex"> <img class="img-70 rounded-full" alt=""
                                        src="../assets/images/user/7.jpg">
                                    <div class="grow">
                                        <h5 class="mb-1">{{ $user->name }}</h5>
                                        <p>{{ $user->email }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <form wire:submit.prevent="updatePassword" class="custom-input">


                            <div class="mb-3">
                                <label class="form-label">Current Password</label>
                                <input class="form-control" type="password" wire:model.defer="current_password">
                                @error('current_password')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- New Password -->
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input class="form-control" type="password" wire:model.defer="password">
                                @error('password')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input class="form-control" type="password" wire:model.defer="password_confirmation">
                            </div>

                            <!-- Submit -->
                            <div class="form-footer">
                                <button class="btn btn-primary btn-block text-white">
                                    Update Password
                                </button>
                            </div>

                            @if (session()->has('message'))
                                <div class="alert alert-success mt-3">
                                    {{ session('message') }}
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-span-8 xl:col-span-12">
                <form class="card">
                    <div class="card-header">
                        <h5 class="card-title">Edit Profile</h5>
                        <div class="card-options"><a class="card-options-collapse" href="#"
                                data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                    class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-12 card-gap custom-input">
                            <div class="col-span-5 xxl:col-span-12 box-col-12">
                                <div class="mb-3">
                                    <label class="form-label" for="companyName">Company</label>
                                    <input class="form-control" id="companyName" type="text" placeholder="Company">
                                </div>
                            </div>
                            <div class="col-span-3 xxl:col-span-6 sm:col-span-12 box-col-6">
                                <div class="mb-3">
                                    <label class="form-label" for="customUsername">Username</label>
                                    <input class="form-control" id="customUsername" type="text"
                                        placeholder="Username">
                                </div>
                            </div>
                            <div class="col-span-4 xxl:col-span-6 sm:col-span-12 box-col-6">
                                <div class="mb-3">
                                    <label class="form-label" for="customAddress">Email Address</label>
                                    <input class="form-control" id="customAddress" type="email" placeholder="Email">
                                </div>
                            </div>
                            <div class="col-span-6 sm:col-span-12">
                                <div class="mb-3">
                                    <label class="form-label" for="customFirstName">First Name</label>
                                    <input class="form-control" id="customFirstName" type="text"
                                        placeholder="Company">
                                </div>
                            </div>
                            <div class="col-span-6 sm:col-span-12">
                                <div class="mb-3">
                                    <label class="form-label" for="customLastName">Last Name</label>
                                    <input class="form-control" id="customLastName" type="text"
                                        placeholder="Last name">
                                </div>
                            </div>
                            <div class="col-span-12">
                                <div class="mb-3">
                                    <label class="form-label" for="customAddress">Address</label>
                                    <textarea class="form-control" id="customAddress" type="text" rows="2.5" placeholder="Home address"></textarea>
                                </div>
                            </div>
                            <div class="col-span-4 xxl:col-span-6 sm:col-span-12 box-col-6">
                                <div class="mb-3">
                                    <label class="form-label" for="customCity">City</label>
                                    <input class="form-control" id="customCity" type="text" placeholder="City">
                                </div>
                            </div>
                            <div class="col-span-3 xxl:col-span-6 sm:col-span-12 box-col-6">
                                <div class="mb-3">
                                    <label class="form-label" for="customPostalCode">Postal Code</label>
                                    <input class="form-control" id="customPostalCode" type="number"
                                        placeholder="Postal code">
                                </div>
                            </div>
                            <div class="col-span-5 xxl:col-span-12 box-col-12">
                                <div class="mb-3">
                                    <label class="form-label" for="customCountry">Country</label>
                                    <select class="form-control btn-square" id="customCountry">
                                        <option value="0">--Select--</option>
                                        <option value="1">Germany</option>
                                        <option value="2">Canada</option>
                                        <option value="3">Usa</option>
                                        <option value="4">Aus</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-span-12">
                                <div>
                                    <label class="form-label" for="aboutMeDesc">About Me</label>
                                    <textarea class="form-control" id="aboutMeDesc" rows="4" placeholder="Enter about your description"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button class="btn btn-primary text-white" type="submit">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
