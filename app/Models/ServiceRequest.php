<?php

namespace App\Models;

use App\Enums\RequestStatus;
use App\Enums\RequestType;
use App\Models\Concerns\Searchable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * What the three online forms have in common: a reference number, a status,
 * and a summary that the admin page and the PDF receipt both print.
 */
abstract class ServiceRequest extends Model
{
    use Searchable;

    protected $attributes = ['status' => 'pending'];

    abstract public static function type(): RequestType;

    abstract public function applicant(): string;

    /** One line for lists, such as the business name. */
    abstract public function subject(): string;

    /** @return array<string, array<string, string|null>> section => label => value */
    abstract public function summary(): array;

    protected static function booted(): void
    {
        static::creating(function (self $request) {
            $request->reference ??= static::newReference();
        });
    }

    /**
     * The random part makes the number impossible to guess, because knowing it
     * is what lets a visitor see the status of a request.
     */
    public static function newReference(): string
    {
        return static::type()->prefix().'-'.now()->format('ym').'-'.Str::upper(Str::random(8));
    }

    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', [RequestStatus::Pending, RequestStatus::InProgress]);
    }

    protected function casts(): array
    {
        return ['status' => RequestStatus::class];
    }

    protected static function peso(string|float|null $amount): string
    {
        return 'PHP '.number_format((float) $amount, 2);
    }
}
