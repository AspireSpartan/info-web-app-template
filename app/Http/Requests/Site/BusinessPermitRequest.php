<?php

namespace App\Http\Requests\Site;

use Illuminate\Validation\Rule;

class BusinessPermitRequest extends SiteFormRequest
{
    protected function fields(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:255'],
            'business_type' => ['required', Rule::in(array_keys(config('site.business_types')))],
            'business_barangay' => ['required', Rule::in(config('site.barangays'))],
            'business_address' => ['required', 'string', 'max:255'],
            'business_phone' => ['nullable', ...self::PHONE],
            'business_email' => ['required', 'email', 'max:255'],
            'owner_first_name' => ['required', 'string', 'max:255'],
            'owner_last_name' => ['required', 'string', 'max:255'],
            'owner_address' => ['required', 'string', 'max:255'],
            'owner_phone' => ['required', ...self::PHONE],
            'owner_email' => ['required', 'email', 'max:255'],
            'business_activity' => ['required', 'string', 'max:5000'],
            'capitalization' => ['required', ...self::MONEY],
            'declaration' => ['accepted'],
        ];
    }
}
