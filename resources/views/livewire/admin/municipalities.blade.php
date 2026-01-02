<div>
    <div class="container main-tasks">
        <div class="email-wrap bookmark-wrap">
            <div class="grid grid-cols-12 gap-3 main-bookmark">
                <div class="col-span-12 xxl:col-span-12 box-col-12">
                    <div class="card heading-space">
                        <div class="card-header card-no-border">
                            <div class="header-top">
                                <h5>{{ __('municipalities') }}</h5>
                            </div>
                        </div>
                        <div class="card-body px-0 pt-0 common-task-table">
                            <div class="overflow-x-auto custom-scrollbar">
                                <div id="main-task-table_wrapper" class="dt-container dt-empty-footer">
                                    <div class="dt-layout-row">
                                        <div class="dt-layout-cell dt-start ">
                                            <div class="dt-length"><select name="main-task-table_length"
                                                    aria-controls="main-task-table" wire:model.live="perPage"
                                                    class="dt-input" id="dt-length-0">
                                                    <option value="10">10</option>
                                                    <option value="20">20</option>
                                                    <option value="50">50</option>
                                                    <option value="50">100</option>
                                                </select><label for="dt-length-0"> {{ __('entries_per_page') }}</label>
                                            </div>
                                        </div>
                                        <div class="dt-layout-cell dt-end">
                                            <div class="dt-search" style="margin-right: 20px;">
                                                <label for="dt-search-0">{{ __('search') }}:</label><input
                                                    type="text" wire:model.live.debounce.500ms="search"
                                                    class="dt-input" id="dt-search-0" placeholder=""
                                                    aria-controls="main-task-table">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="dt-layout-row dt-layout-table">
                                        <div class="dt-layout-cell ">
                                            <table class="table dataTable" aria-describedby="main-task-table_info">

                                                <thead>
                                                    <tr role="row">
                                                        <th>#</th>
                                                        <th>{{ __('municipality') }}</th>
                                                        <th>{{ __('district') }}</th>
                                                        <th>{{ __('area_sq_km') }}</th>
                                                        <th>{{ __('website') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($this->municipalities as $index => $municipality)
                                                        <tr>
                                                            <td>
                                                                <x-table-serial-number :paginator="$this->municipalities"
                                                                    :index="$index" :key="$municipality->id" />
                                                            </td>

                                                            <td>{{ app()->getLocale() === 'en' ? $municipality->name_en : $municipality->name_np }}
                                                            </td>
                                                            <td>{{ app()->getLocale() === 'en' ? $municipality->district->name_en : $municipality->district->name_np }}
                                                            </td>
                                                            <td>{{ app()->getLocale() === 'en' ? $municipality->area_sq_km_en : $municipality->area_sq_km_np }}
                                                            </td>
                                                            <td>
                                                                @if ($municipality->website)
                                                                    <a href="{{ $municipality->website }}"
                                                                        target="_blank" class="text-primary">
                                                                        {{ $municipality->website }}
                                                                    </a>
                                                                @endif
                                                            </td>

                                                        </tr>
                                                    @endforeach

                                                </tbody>
                                                <tfoot></tfoot>
                                            </table>
                                        </div>
                                    </div>

                                    <x-table-pagination :paginator="$this->municipalities" />

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
