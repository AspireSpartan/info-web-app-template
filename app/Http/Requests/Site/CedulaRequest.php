<?php

namespace App\Http\Requests\Site;

use Illuminate\Validation\Rule;

class CedulaRequest extends SiteFormRequest
{
    protected function fields(): array
    {
        return [
            'last_name' => ['required', 'string', 'max:255'],
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'barangay' => ['required', Rule::in(config('site.barangays'))],
            'residential_address' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date_format:Y-m-d', 'before:today', 'after:1900-01-01'],
            'place_of_birth' => ['required', 'string', 'max:255'],
            'citizenship' => ['required', 'string', 'max:255'],
            'civil_status' => ['required', Rule::in(array_keys(config('site.civil_statuses')))],
            'profession' => ['required', 'string', 'max:255'],
            'gross_annual_income' => ['required', ...self::MONEY],
            'declaration' => ['accepted'],
        ];
    }
}
