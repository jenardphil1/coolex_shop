<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('format_php')) {
    /**
     * Formats a raw USD or PHP price into a Philippine Peso display string.
     *
     * @param float $amount The price to format
     * @param bool $is_usd True if the amount is in USD and needs converting (e.g. API cards). False if already PHP.
     * @return string Formatted string like "₱1,234.56"
     */
    function format_php($amount, $is_usd = true)
    {
        $exchange_rate = 56.00; // Fixed configurable exchange rate
        
        $amount = (float) $amount;
        if ($is_usd) {
            $amount = $amount * $exchange_rate;
        }

        return '₱' . number_format($amount, 2);
    }
}

if (!function_exists('convert_to_php')) {
    /**
     * Converts USD numerical value to PHP numerical value for cart math and database storage.
     */
    function convert_to_php($amount)
    {
        $exchange_rate = 56.00;
        return (float)$amount * $exchange_rate;
    }
}
