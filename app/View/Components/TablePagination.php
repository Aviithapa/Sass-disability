<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\Component;

class TablePagination extends Component
{
    public $paginator;
    public string $locale;

    /**
     * Create a new component instance.
     */
    public function __construct(LengthAwarePaginator $paginator, ?string $locale = null)
    {
        $this->paginator = $paginator;
        $this->locale = $locale ?? app()->getLocale();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.table-pagination');
    }
}
