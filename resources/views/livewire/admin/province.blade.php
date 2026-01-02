<div class="container-fluid">
    <div class="grid grid-cols-12 gap-6 card-gap">

        {{-- FORM --}}
        {{-- <div class="col-span-4 xl:col-span-4">
            <div class="card">
                <div class="card-header">
                    <h5>
                        {{ $editingId ? __('edit') : __('add') }}
                    </h5>
                </div>

                <div class="card-body">
                    <form wire:submit.prevent="{{ $editingId ? 'update' : 'store' }}">
                        <div class="mb-3">
                            <label class="form-label">{{ __('name_nepali') }}</label>
                            <input type="text" wire:model.defer="name_np" class="form-control">
                            @error('name_nepali')
                                <small class="font-danger">{{ __('required_field') }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('name_english') }}</label>
                            <input type="text" wire:model.defer="name_en" class="form-control">
                            @error('name_english')
                                <small class="font-danger">{{ __('required_field') }}</small>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label class="form-label">{{ __('points') }}</label>
                            <input type="text" wire:model.defer="points" class="form-control">
                            @error('points')
                                <small class="font-danger">{{ __('invalid_number') }}</small>
                            @enderror
                        </div>

                        <button class="btn btn-primary text-white w-full">
                            {{ $editingId ? __('update') : __('save') }}
                        </button>
                    </form>
                </div>
            </div>
        </div> --}}

        {{-- TABLE --}}
        <div class="col-span-12 xl:col-span-12">

            <div class="card">
                <div class="card-header">
                    <h5>{{ __('provinces') }}</h5>
                </div>

                <div class="card-body">
                    <div class="grid grid-cols-12 card-gap widget-grid">
                        @forelse($this->provinces as $province)
                            <div class="col-span-4 sm:col-span-12">
                                <div class="card widget-1">
                                    <div class="card-body">
                                        <div class="widget-content">
                                            <div class="widget-round secondary">
                                                <div class="bg-round secondary" style="background: white">
                                                    {{ app()->getLocale() === 'en' ? $province->area_sq_km_en : $province->area_sq_km_np }}
                                                </div>
                                            </div>
                                            <div>
                                                <h6> {{ app()->getLocale() === 'en' ? $province->name_en : $province->name_np }}
                                                </h6>
                                                <span class="f-light">
                                                    {{ app()->getLocale() === 'en' ? $province->headquarter_en : $province->headquarter_np }}</span>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="flex justify-between">
                                                <div wire:ignore>
                                                    <button type="button" wire:click="edit({{ $province->id }})"
                                                        class="btn-icon p-1">
                                                        <i data-feather="edit" class="font-success"></i>
                                                    </button>
                                                </div>

                                                {{-- Delete Icon --}}
                                                <div wire:ignore>
                                                    <button type="button" wire:click="delete({{ $province->id }})"
                                                        onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                                                        class="btn-icon p-1">
                                                        <i data-feather="trash" class="font-danger"></i>
                                                    </button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-4 sm:col-span-12">
                                {{ __('no_records') }}
                            </div>
                        @endforelse

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
