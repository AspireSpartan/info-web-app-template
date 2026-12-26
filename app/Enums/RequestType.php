<?php

namespace App\Enums;

use App\Http\Requests\Site\BusinessPermitRequest;
use App\Http\Requests\Site\CedulaRequest;
use App\Http\Requests\Site\ConcernRequest;
use App\Http\Requests\Site\SiteFormRequest;
use App\Models\BusinessPermit;
use App\Models\CedulaApplication;
use App\Models\Concern;
use App\Models\ServiceRequest;

/**
 * The online services. The value is the word used in the web address.
 *
 * To add a service: add a case, a model that extends ServiceRequest, a form
 * request with its rules, and a form in resources/views/site/services.
 */
enum RequestType: string
{
    case Cedula = 'cedula';
    case BusinessPermit = 'business-permit';
    case Concern = 'report-concern';

    /** @return list<self> */
    public static function enabled(): array
    {
        return array_values(array_filter(self::cases(), fn (self $type) => $type->isEnabled()));
    }

    /** Finds a request of any type by its reference number. */
    public static function find(string $reference): ?ServiceRequest
    {
        $reference = strtoupper(trim($reference));

        foreach (self::cases() as $type) {
            if (str_starts_with($reference, $type->prefix().'-')) {
                return $type->model()::firstWhere('reference', $reference);
            }
        }

        return null;
    }

    public function isEnabled(): bool
    {
        return (bool) config("site.services.{$this->value}", true);
    }

    /** The short name in menus. */
    public function label(): string
    {
        return match ($this) {
            self::Cedula => 'Cedula',
            self::BusinessPermit => 'Business Permit',
            self::Concern => 'Report Concern',
        };
    }

    /** The heading of the admin list. */
    public function plural(): string
    {
        return match ($this) {
            self::Cedula => 'Cedula applications',
            self::BusinessPermit => 'Business permit applications',
            self::Concern => 'Reported concerns',
        };
    }

    /** The heading of the form and the receipt. */
    public function title(): string
    {
        return match ($this) {
            self::Cedula => 'Community Tax Certificate (Cedula) Application',
            self::BusinessPermit => 'Business Permit Application',
            self::Concern => 'Concern Report',
        };
    }

    public function prefix(): string
    {
        return match ($this) {
            self::Cedula => 'CT',
            self::BusinessPermit => 'BP',
            self::Concern => 'RC',
        };
    }

    /** @return class-string<ServiceRequest> */
    public function model(): string
    {
        return match ($this) {
            self::Cedula => CedulaApplication::class,
            self::BusinessPermit => BusinessPermit::class,
            self::Concern => Concern::class,
        };
    }

    /** @return class-string<SiteFormRequest> */
    public function formRequest(): string
    {
        return match ($this) {
            self::Cedula => CedulaRequest::class,
            self::BusinessPermit => BusinessPermitRequest::class,
            self::Concern => ConcernRequest::class,
        };
    }

    /** @return list<RequestStatus> */
    public function statuses(): array
    {
        return match ($this) {
            self::Cedula => [RequestStatus::Pending, RequestStatus::Done, RequestStatus::Rejected],
            self::BusinessPermit => [RequestStatus::Pending, RequestStatus::Approved, RequestStatus::Rejected],
            self::Concern => [RequestStatus::Pending, RequestStatus::InProgress, RequestStatus::Resolved],
        };
    }
}
