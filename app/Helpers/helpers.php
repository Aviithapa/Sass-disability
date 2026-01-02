<?php

if (!function_exists('toNepaliNumber')) {
    function toNepaliNumber($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $np = ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'];
        return str_replace($en, $np, $number);
    }
}

if (!function_exists('routePermission')) {
    function routePermission()
    {
        $name = request()->route()->getName(); // dashboard.users.index
        [$module, $action] = explode('.', str_replace('dashboard.', '', $name));

        return match ($action) {
            'index' => "view_{$module}",
            'create' => "create_{$module}",
            'edit' => "edit_{$module}",
            'delete' => "delete_{$module}",
            default => null,
        };
    }
}
