<div class="container">
    <div class="grid grid-cols-12 card-gap">

        <div class="col-span-12 xl:col-span-12">
            <div class="card">
                <div class="card-header">
                    <h5>Customer Registration Form</h5>
                    <p class="f-m-light mt-1">Please register new customer.</p>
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

                        <!-- Website -->
                        <div class="col-span-6 sm:col-span-12">
                            <label>Website</label>
                            <input type="text" wire:model.defer="website" class="form-control">
                            @error('website')
                                <span class="font-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div class="col-span-6 sm:col-span-12">
                            <label>Address</label>
                            <input type="text" wire:model.defer="address" class="form-control">
                            @error('address')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-6 sm:col-span-12">
                            <label>Status</label>
                            <select wire:model.defer="status" class="form-control">
                                <option value="">Select Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">In-Active</option>
                                <option value="suspended">Suspended</option>
                                <option value="quoted">Quoted</option>
                            </select>
                            @error('status')
                                <span class="font-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Municipality -->
                        <div class="col-span-12 sm:col-span-12">
                            <label>Municipality <span class="txt-danger">*</span></label>
                            <select id="municipality" wire:model.defer="municipality_id" class="form-control select2">
                                <option value="">Select Municipality</option>
                                @foreach ($this->municipalities as $municipality)
                                    <option value="{{ $municipality->id }}">
                                        {{ $municipality->name_en }}
                                    </option>
                                @endforeach
                            </select>
                            @error('municipality_id')
                                <span class="font-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-span-12">
                            <label>{{ __('photo') }} <span class="font-danger">*</span></label>
                            @if ($editingId && $customer && $customer->getFirstMediaUrl('logo'))
                                <div class="mb-2">
                                    <img src="{{ $customer->getFirstMediaUrl('logo') }}" alt="Logo"
                                        class="w-32 h-32 object-cover rounded">
                                </div>
                            @endif
                            <input type="file" wire:model="logo" class="form-control" accept="image/*">
                            @error('logo')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-span-12">
                            <label>{{ __('stamp') }} <span class="font-danger">*</span></label>
                            @if ($editingId && $customer && $customer->getFirstMediaUrl('stamp'))
                                <div class="mb-2">
                                    <img src="{{ $customer->getFirstMediaUrl('stamp') }}" alt="Logo"
                                        class="w-32 h-32 object-cover rounded">
                                </div>
                            @endif
                            <input type="file" wire:model="stamp" class="form-control" accept="image/*">
                            @error('stamp')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <!-- Submit -->
                        <div class="col-span-12 mt-4">
                            <button type="submit" class="btn btn-primary text-white">Register Customer</button>
                            <button type="button" wire:click="resetInput"
                                class="btn btn-secondary  text-white">Reset</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
