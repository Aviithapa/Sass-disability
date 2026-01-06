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
                <form class="card" wire:submit.prevent="update">
                    <div class="card-header">
                        <h5 class="card-title">Edit Profile</h5>
                        <div class="card-options"><a class="card-options-collapse" href="#"
                                data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                                class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                                    class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-12 card-gap custom-input">
                            <div class="col-span-6 xxl:col-span-12 box-col-12">
                                <div class="mb-3">
                                    <label class="form-label" for="name">Name</label>
                                    <input type="text" wire:model.defer="name" class="form-control">
                                    @error('name')
                                        <span class="font-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-span-6 xxl:col-span-12 box-col-12">
                                <div class="mb-3">
                                    <label class="form-label" for="name">Name Nepali</label>
                                    <input type="text" wire:model.defer="name_nepali" class="form-control">
                                    @error('name_nepali')
                                        <span class="font-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-span-6 xxl:col-span-12 box-col-12">
                                <div class="mb-3">
                                    <label class="form-label" for="designation">Designation</label>
                                    <input type="text" wire:model.defer="designation" class="form-control">
                                    @error('designation')
                                        <span class="font-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-span-6 xxl:col-span-12 box-col-12">
                                <div class="mb-3">
                                    <label class="form-label" for="designation_nepali">Designation Nepali</label>
                                    <input type="text" wire:model.defer="designation_nepali" class="form-control">
                                    @error('designation_nepali')
                                        <span class="font-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-span-6 xxl:col-span-6 sm:col-span-12 box-col-6">
                                <div class="mb-3">
                                    <label class="form-label" for="customUsername">Email</label>
                                    <input type="email" wire:model.defer="email" class="form-control">
                                    @error('email')
                                        <span class="font-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-span-6 xxl:col-span-6 sm:col-span-12 box-col-6">
                                <div class="mb-3">
                                    <label class="form-label" for="customAddress">Phone</label>
                                    <input type="text" wire:model.defer="phone" class="form-control">
                                    @error('phone')
                                        <span class="font-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-span-6 sm:col-span-12">
                                <label>Role <span class="txt-danger">*</span></label>
                                <select wire:model.defer="role_id" class="form-control select2">
                                    <option value="">Select Role</option>
                                    @foreach ($this->roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                @error('role_id')
                                    <span class="font-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-span-6 sm:col-span-12">
                                <label>Customer <span class="txt-danger">*</span></label>
                                <select wire:model.defer="customer_id" class="form-control select2">
                                    <option value="">Select Customer</option>
                                    @foreach ($this->customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                    @endforeach
                                </select>
                                @error('customer_id')
                                    <span class="font-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-span-12 sm:col-span-12">
                                <label>Status <span class="txt-danger">*</span></label>
                                <select wire:model.defer="status" class="form-control">
                                    <option value="">Select Status</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">In-Active</option>
                                    <option value="suspended">Suspended</option>
                                    <option value="pending">Pending</option>
                                </select>
                                @error('status')
                                    <span class="font-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-span-6">
                                <label>{{ __('Black Signature') }} <span class="font-danger">*</span></label>
                                @if ($user && $user->getFirstMediaUrl('black_signature'))
                                    <div class="mb-2">
                                        <img src="{{ $user->getFirstMediaUrl('black_signature') }}" alt="Logo"
                                            class="w-32 h-32 object-cover rounded">
                                    </div>
                                @endif
                                <input type="file" wire:model="black_signature" class="form-control"
                                    accept="image/*">
                                @error('black_signature')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-span-6">
                                <label>{{ __('Red Signature') }} <span class="font-danger">*</span></label>
                                @if ($user && $user->getFirstMediaUrl('red_signature'))
                                    <div class="mb-2">
                                        <img src="{{ $user->getFirstMediaUrl('red_signature') }}" alt="Logo"
                                            class="w-32 h-32 object-cover rounded">
                                    </div>
                                @endif
                                <input type="file" wire:model="red_signature" class="form-control"
                                    accept="image/*">
                                @error('red_signature')
                                    <small class="font-danger">{{ $message }}</small>
                                @enderror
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
