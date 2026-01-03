<?php

namespace App\Services;

class NepaliCalendar
{
    public function engToNep($y, $m, $d)
    {
        // Replace with real conversion logic or library
        return sprintf('%04d-%02d-%02d', $y + 57, $m, $d);
    }

    public function nepToEng($y, $m, $d)
    {
        return [
            'year'  => $y - 57,
            'month' => $m,
            'day'   => $d,
        ];
    }
}
