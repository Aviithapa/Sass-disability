<?php

namespace App\Services\Sidebar;

use Illuminate\Support\Facades\Route;

class SidebarMenu
{
    public function items(): array
    {
        return collect(config('vuexy.menu'))->filter(fn($item) => $this->canView($item))->map(fn($item) => $this->formatItem($item))->toArray();
    }

    protected function canView(array $item): bool
    {
        if (!isset($item['can'])) {
            return true;
        }

        return auth()->check() && auth()->user()->can($item['can']);
    }

    protected function formatItem(array $item): array
    {
        // Header
        if (isset($item['header'])) {
            return $item;
        }

        $item['active'] = $this->isActive($item);

        if (!empty($item['submenu'])) {
            $item['submenu'] = collect($item['submenu'])->filter(fn($sub) => $this->canView($sub))->map(fn($sub) => $this->formatSubItem($sub))->values()->toArray();
        }

        return $item;
    }

    protected function formatSubItem(array $sub): array
    {
        $sub['active'] = isset($sub['route']) ? Route::is($sub['route'] . '*') : false;

        return $sub;
    }

    protected function isActive(array $item): bool
    {
        if (!isset($item['active'])) {
            return false;
        }

        return Route::is($item['active']);
    }
}
