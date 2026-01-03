<div class="container">
    <div class="grid grid-cols-12 card-gap">

        <div class="col-span-12 xl:col-span-12">
            <div class="card">
                <div class="card-header">
                    <h5>User Registration Form</h5>
                    <p class="f-m-light mt-1">Please register new users.</p>
                </div>
                <div class="card-body">

                    @if (session()->has('message'))
                        <div class="alert alert-success">{{ session('message') }}</div>
                    @endif

                    <form wire:submit="save" class="grid grid-cols-12 gap-3">

                        <!-- Name -->
                        <div class="col-span-6 sm:col-span-12">
                            <label>Name <span class="txt-danger">*</span></label>
                            <input type="text" wire:model.defer="name" class="form-control">
                            @error('name')
                                <span class="font-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="col-span-6 sm:col-span-12">
                            <label>Email</label>
                            <input type="email" wire:model.defer="email" class="form-control">
                            @error('email')
                                <span class="font-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="col-span-6 sm:col-span-12">
                            <label>Phone</label>
                            <input type="text" wire:model.defer="phone" class="form-control">
                            @error('phone')
                                <span class="font-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">

                            <div class="mb-3">
                                <label class="form-label">
                                    Password
                                    @if ($editingId)
                                        <small class="text-muted">(leave blank to keep current)</small>
                                    @endif
                                </label>
                                <input type="password" wire:model.defer="password" class="form-control">
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-span-6 sm:col-span-12">


                            <!-- Confirm Password -->
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" wire:model.defer="password_confirmation" class="form-control">
                            </div>

                        </div>


                        <div class="col-span-6 sm:col-span-6">
                            <label>Role <span class="txt-danger">*</span></label>
                            <select id="role" wire:model.defer="role_id" class="form-control select2">
                                <option value="">Select Role</option>
                                @foreach ($this->roles as $role)
                                    <option value="{{ $role->id }}">
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role_id')
                                <span class="font-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-6">
                            <label>Customer <span class="txt-danger">*</span></label>
                            <select id="customer" wire:model.defer="customer_id" class="form-control select2">
                                <option value="">Select Customer</option>
                                @foreach ($this->customers as $customer)
                                    <option value="{{ $customer->id }}">
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <span class="font-danger">{{ $message }}</span>
                            @enderror
                        </div>


                        <!-- Submit -->
                        <div class="col-span-12 mt-4">
                            <button type="submit" class="btn btn-primary text-white">Register User</button>
                            <button type="button" wire:click="resetInput"
                                class="btn btn-secondary  text-white">Reset</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
