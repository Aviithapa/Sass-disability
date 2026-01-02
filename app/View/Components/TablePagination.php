<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TablePagination extends Component
{
    public $paginator;
    public $locale;
    /**
     * Create a new component instance.
      * @param  LengthAwarePaginator $paginator
     */
    public function __construct($paginator)
    {
        $this->paginator = $paginator;

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.table-pagination');
    }
}
