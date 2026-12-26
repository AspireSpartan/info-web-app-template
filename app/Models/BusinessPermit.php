<?php

namespace App\Models;

use App\Enums\RequestType;

class BusinessPermit extends ServiceRequest
{
    protected const SEARCHABLE = ['reference', 'business_name', 'owner_first_name', 'owner_last_name', 'business_barangay'];

    protected $fillable = [
        'business_name', 'business_type', 'business_barangay', 'business_address', 'business_phone', 'business_email',
        'owner_first_name', 'owner_last_name', 'owner_address', 'owner_phone', 'owner_email',
        'business_activity', 'capitalization',
    ];

    public static function type(): RequestType
    {
        return RequestType::BusinessPermit;
    }

    public function applicant(): string
    {
        return "{$this->owner_first_name} {$this->owner_last_name}";
    }

    public function subject(): string
    {
        return $this->business_name;
    }

    public function summary(): array
    {
        return [
            'Business Information' => [
                'Business Name' => $this->business_name,
                'Type of Business' => config("site.business_types.{$this->business_type}", $this->business_type),
                'Barangay' => $this->business_barangay,
                'Address' => $this->business_address,
                'Phone' => $this->business_phone,
                'Email' => $this->business_email,
            ],
            'Owner / Applicant' => [
                'Name' => $this->applicant(),
                'Residential Address' => $this->owner_address,
                'Phone' => $this->owner_phone,
                'Email' => $this->owner_email,
            ],
            'Business Activity' => [
                'Activity' => $this->business_activity,
                'Capitalization' => self::peso($this->capitalization),
            ],
        ];
    }

    protected function casts(): array
    {
        return [...parent::casts(), 'capitalization' => 'decimal:2'];
    }
}
