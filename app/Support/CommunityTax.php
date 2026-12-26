<?php

namespace App\Support;

class CommunityTax
{
    /** The tax due for one person with this yearly income, in pesos. */
    public static function for(float $grossAnnualIncome): float
    {
        $rules = config('site.community_tax');
        $additional = floor(max(0, $grossAnnualIncome) / $rules['per']) * $rules['rate'];

        return (float) ($rules['basic'] + min($additional, $rules['maximum_additional']));
    }
}
