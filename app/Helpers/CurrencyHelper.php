<?php

if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $short = false) {
        if ($short) {
            if ($amount >= 1000000000) {
                return '$' . number_format($amount / 1000000000, 1) . 'B';
            } elseif ($amount >= 1000000) {
                return '$' . number_format($amount / 1000000, 1) . 'M';
            } elseif ($amount >= 1000) {
                return '$' . number_format($amount / 1000, 0) . 'K';
            }
            return '$' . number_format($amount, 0);
        }
        
        return '$' . rtrim(rtrim(number_format($amount, 2, '.', ','), '0'), '.') ?: '0';
    }
}