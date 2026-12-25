<?php

function jalali_date($date)
{
    if (empty($date)) {
        return "-";
    }

    $parts = explode("-", trim($date));

    if (count($parts) != 3) {
        return $date;
    }

    $gy = (int)$parts[0];
    $gm = (int)$parts[1];
    $gd = (int)$parts[2];

    $g_days_in_month = array(
        31, 28, 31, 30, 31, 30,
        31, 31, 30, 31, 30, 31
    );

    $j_days_in_month = array(
        31, 31, 31, 31, 31, 31,
        30, 30, 30, 30, 30, 29
    );

    $gy -= 1600;
    $gd--;

    $days = 365 * $gy
        + (int)(($gy + 3) / 4)
        - (int)(($gy + 99) / 100)
        + (int)(($gy + 399) / 400);

    for ($i = 0; $i < $gm - 1; $i++) {
        $days += $g_days_in_month[$i];
    }

    if (
        $gm > 2 &&
        (
            ($gy % 4 == 0 && $gy % 100 != 0)
            || ($gy % 400 == 0)
        )
    ) {
        $days++;
    }

    $days += $gd;

    $days -= 79;

    $jy = 979 + 33 * (int)($days / 12053);
    $days %= 12053;

    $jy += 4 * (int)($days / 1461);
    $days %= 1461;

    if ($days > 365) {
        $jy += (int)(($days - 1) / 365);
        $days = ($days - 1) % 365;
    }

    if ($days < 186) {
        $jm = 1 + (int)($days / 31);
        $jd = 1 + ($days % 31);
    } else {
        $jm = 7 + (int)(($days - 186) / 30);
        $jd = 1 + (($days - 186) % 30);
    }

    return $jy
        . "/"
        . str_pad($jm, 2, "0", STR_PAD_LEFT)
        . "/"
        . str_pad($jd, 2, "0", STR_PAD_LEFT);
}