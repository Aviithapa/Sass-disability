<div class="container-fluid">
    <div class="grid grid-cols-12 gap-6 card-gap">

        {{-- FORM --}}
        <div class="col-span-6 xl:col-span-6">
            <div class="card">
                <div class="card-header">
                    <h5>
                        {{ $editingId ? __('edit') : __('add') }}
                    </h5>
                </div>

                <div class="card-body">
                    <form wire:submit.prevent="{{ $editingId ? 'update' : 'store' }}">
                        <div class="mb-3">
                            <label class="form-label">{{ __('name') }}</label>
                            <input type="text" wire:model.defer="name" class="form-control">
                            @error('name')
                                <small class="font-danger">{{ __('required_field') }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Permissions</label>
                            <div class="max-h-64 overflow-y-auto border p-2">
                                @foreach ($this->groupedPermissions as $module => $perms)
                                    <div class="mb-3">
                                        <h6 class="font-semibold text-gray-700 mb-1">{{ ucfirst($module) }}</h6>
                                        <div class="grid grid-cols-12 gap-2">
                                            @foreach ($perms as $perm)
                                                <div class="col-span-4 sm:col-span-12">
                                                    <div class="flex  gap-2">
                                                        <input type="checkbox" wire:model.defer="selectedPermissions"
                                                            value="{{ $perm['id'] }}" id="perm_{{ $perm['id'] }}">
                                                        <label for="perm_{{ $perm['id'] }}"
                                                            class="ml-2 mt-2">{{ $perm['action'] }}</label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('selectedPermissions')
                                <small class="font-danger">{{ $message }}</small>
                            @enderror
                        </div>




                        <button class="btn btn-primary text-white w-full">
                            {{ $editingId ? __('update') : __('save') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="col-span-6 xl:col-span-6">

            <div class="card">
                <div class="card-header">
                    <h5></h5>
                </div>

                <div class="card-body">
                    <div class="grid grid-cols-12 card-gap widget-grid">
                        @forelse($roles as $role)
                            <div class="col-span-4 sm:col-span-12">
                                <div class="card widget-1">
                                    <div class="card-body">
                                        <div class="widget-content">
                                            <div class="widget-round secondary">
                                                <div class="bg-round secondary" style="background: white">
                                                    {{ $role->guard }}
                                                </div>
                                            </div>
                                            <div>
                                                <h6>
                                                    {{ $role->name }}
                                                </h6>

                                            </div>
                                        </div>
                                        <div>
                                            <div class="flex justify-between">
                                                <div wire:ignore>
                                                    <button type="button" wire:click="edit({{ $role->id }})"
                                                        class="btn-icon p-1">
                                                        <i data-feather="edit" class="font-success"></i>
                                                    </button>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            {{ __('no_records') }}
                        @endforelse

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
