<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\Component;

class TableSerialNumber extends Component
{
    public LengthAwarePaginator $paginator;
    public int $index;

    /**
     * Create a new component instance.
     */
    public function __construct(LengthAwarePaginator $paginator, int $index)
    {
        $this->paginator = $paginator;
        $this->index = $index;
    }

    /**
     * Calculate serial number based on pagination
     */
    public function calculateSerial(): string
    {
        $serial = ($this->paginator->currentPage() - 1) * $this->paginator->perPage() + $this->index + 1;
        return app()->getLocale() === 'en' ? (string)$serial : toNepaliNumber($serial);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.table-serial-number');
    }
}
