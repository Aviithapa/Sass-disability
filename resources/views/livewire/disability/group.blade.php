<div class="container-fluid">
    <div class="grid grid-cols-12 gap-6 card-gap">

        {{-- FORM --}}
        <div class="col-span-4 xl:col-span-4">
            <div class="card">
                <div class="card-header">
                    <h5>
                        {{ $editingId ? __('edit_severity') : __('add_severity') }}
                    </h5>
                </div>

                <div class="card-body">
                    <form wire:submit.prevent="{{ $editingId ? 'update' : 'store' }}">
                        <div class="mb-3">
                            <label class="form-label">{{ __('name_nepali') }}</label>
                            <input type="text" wire:model.defer="name_nepali" class="form-control">
                            @error('name_nepali')
                                <small class="font-danger">{{ __('required_field') }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('name_english') }}</label>
                            <input type="text" wire:model.defer="name_english" class="form-control">
                            @error('name_english')
                                <small class="font-danger">{{ __('required_field') }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('severity_name_nepali') }}</label>
                            <input type="text" wire:model.defer="severity_name_nepali" class="form-control">
                            @error('severity_name_nepali')
                                <small class="font-danger">{{ __('required_field') }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('severity_name_english') }}</label>
                            <input type="text" wire:model.defer="severity_name_english" class="form-control">
                            @error('severity_name_english')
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

                        <div class="mb-3">
                            <label class="form-label">{{ __('color') }}</label>
                            <input type="color" wire:model.defer="color" class="form-control">
                            @error('color')
                                <small class="font-danger">{{ __('required_field') }}</small>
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
        <div class="col-span-8 xl:col-span-8">

            <div class="card">
                <div class="card-header">
                    <h5>{{ __('classification_severity') }}</h5>
                </div>

                <div class="card-body">
                    <div class="grid grid-cols-12 card-gap widget-grid">
                        @forelse($this->severities as $severity)
                            <div class="col-span-6 sm:col-span-12">
                                <div class="card widget-1">
                                    <div class="card-body">
                                        <div class="widget-content">
                                            <div class="widget-round secondary"
                                                style="background: {{ $severity->color }}; border-color: {{ $severity->color }}">
                                                <div class="bg-round secondary"
                                                    style="background: {{ $severity->color }}">
                                                    {{-- {{ $severity->points }} --}}
                                                </div>
                                            </div>
                                            <div>
                                                <h6> {{ app()->getLocale() === 'en' ? $severity->severity_name_english : $severity->severity_name_nepali }}
                                                </h6>
                                                <span class="f-light">
                                                    {{ app()->getLocale() === 'en' ? $severity->name_english : $severity->name_nepali }}</span>
                                            </div>
                                        </div>
                                        @role('Super Admin')
                                            <div>
                                                <div class="flex justify-between">
                                                    <div wire:ignore>
                                                        <button type="button" wire:click="edit({{ $severity->id }})"
                                                            class="btn-icon p-1">
                                                            <i data-feather="edit" class="font-success"></i>
                                                        </button>
                                                    </div>

                                                    <div wire:ignore>
                                                        <button type="button" wire:click="delete({{ $severity->id }})"
                                                            onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                                                            class="btn-icon p-1">
                                                            <i data-feather="trash" class="font-danger"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                            </div>
                                        @endrole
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
