<?php

namespace App\Http\Requests\Site;

use Illuminate\Validation\Rule;

class ConcernRequest extends SiteFormRequest
{
    protected function fields(): array
    {
        return [
            'reporter_name' => ['required', 'string', 'max:255'],
            'reporter_email' => ['required', 'email', 'max:255'],
            'reporter_phone' => ['nullable', ...self::PHONE],
            'reporter_address' => ['nullable', 'string', 'max:255'],
            'concern_date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today', 'after:1900-01-01'],
            'concern_time' => ['nullable', 'date_format:H:i'],
            'concern_barangay' => ['required', Rule::in(config('site.barangays'))],
            'concern_place' => ['nullable', 'string', 'max:255'],
            'concern_description' => ['required', 'string', 'max:5000'],
        ];
    }
}
