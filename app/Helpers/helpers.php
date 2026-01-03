<?php

use Carbon\Carbon;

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

if (!function_exists('nepToEng')) {
    /**
     * Convert Nepali (BS) date to English (AD)
     * @param string $nepDate (YYYY-MM-DD)
     * @return string|null (Y-m-d)
     */
    function nepToEng($nepDate)
    {
        if (!$nepDate) {
            return null;
        }

        [$year, $month, $day] = explode('-', $nepDate);

        $nepali = new \App\Services\NepaliCalendar();

        $eng = $nepali->nepToEng($year, $month, $day);

        return Carbon::create($eng['year'], $eng['month'], $eng['day'])->format('Y-m-d');
    }
}

if (!function_exists('engToNep')) {
    /**
     * Convert English (AD) date to Nepali (BS)
     * @param string|Carbon $engDate (Y-m-d)
     * @return string|null (YYYY-MM-DD)
     */
    function engToNep($engDate)
    {
        if (!$engDate) {
            return null;
        }

        $date = $engDate instanceof Carbon ? $engDate : Carbon::parse($engDate);

        // Example using nepali calendar class
        $nepali = new \App\Services\NepaliCalendar();

        return $nepali->engToNep($date->year, $date->month, $date->day);
    }
}
