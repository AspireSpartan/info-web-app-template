<?php

namespace App\Models;

use App\Enums\RequestType;
use App\Support\CommunityTax;

class CedulaApplication extends ServiceRequest
{
    protected const SEARCHABLE = ['reference', 'last_name', 'first_name', 'barangay'];

    protected $fillable = [
        'last_name', 'first_name', 'middle_name', 'suffix', 'barangay', 'residential_address',
        'date_of_birth', 'place_of_birth', 'citizenship', 'civil_status', 'profession', 'gross_annual_income',
    ];

    protected static function booted(): void
    {
        parent::booted();

        // The amount is always worked out here, never taken from the form.
        static::saving(function (self $cedula) {
            $cedula->community_tax_due = CommunityTax::for((float) $cedula->gross_annual_income);
        });
    }

    public static function type(): RequestType
    {
        return RequestType::Cedula;
    }

    public function applicant(): string
    {
        return collect([$this->first_name, $this->middle_name, $this->last_name, $this->suffix])->filter()->implode(' ');
    }

    public function subject(): string
    {
        return self::peso($this->community_tax_due).' tax due';
    }

    public function summary(): array
    {
        return [
            'Personal Information' => [
                'Name' => $this->applicant(),
                'Barangay' => $this->barangay,
                'Residential Address' => $this->residential_address,
                'Date of Birth' => $this->date_of_birth->format('F j, Y'),
                'Place of Birth' => $this->place_of_birth,
                'Citizenship' => $this->citizenship,
                'Civil Status' => config("site.civil_statuses.{$this->civil_status}", $this->civil_status),
                'Profession / Occupation' => $this->profession,
            ],
            'Income and Tax Details' => [
                'Gross Annual Income' => self::peso($this->gross_annual_income),
                'Community Tax Due' => self::peso($this->community_tax_due),
            ],
        ];
    }

    protected function casts(): array
    {
        return [
            ...parent::casts(),
            'date_of_birth' => 'date',
            'gross_annual_income' => 'decimal:2',
            'community_tax_due' => 'decimal:2',
        ];
    }
}
