<?php

namespace App\Models;

use App\Enums\ConcernPriority;
use App\Enums\RequestType;
use Illuminate\Support\Carbon;

class Concern extends ServiceRequest
{
    protected const SEARCHABLE = ['reference', 'reporter_name', 'concern_barangay', 'concern_description'];

    protected $attributes = ['status' => 'pending', 'priority' => 'normal'];

    protected $fillable = [
        'reporter_name', 'reporter_email', 'reporter_phone', 'reporter_address',
        'concern_date', 'concern_time', 'concern_barangay', 'concern_place', 'concern_description',
    ];

    public static function type(): RequestType
    {
        return RequestType::Concern;
    }

    public function applicant(): string
    {
        return $this->reporter_name;
    }

    public function subject(): string
    {
        return $this->concern_barangay;
    }

    public function summary(): array
    {
        return [
            'Reporter' => [
                'Name' => $this->reporter_name,
                'Email' => $this->reporter_email,
                'Phone' => $this->reporter_phone,
                'Address' => $this->reporter_address,
            ],
            'Concern' => [
                'Date' => $this->concern_date->format('F j, Y'),
                'Time' => $this->concern_time ? Carbon::parse($this->concern_time)->format('g:i A') : null,
                'Barangay' => $this->concern_barangay,
                'Exact Place' => $this->concern_place,
                'Description' => $this->concern_description,
            ],
        ];
    }

    protected function casts(): array
    {
        return [...parent::casts(), 'concern_date' => 'date', 'priority' => ConcernPriority::class];
    }
}
