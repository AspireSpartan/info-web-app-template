<?php

namespace Tests\Feature;

use App\Enums\RequestStatus;
use App\Models\BusinessPermit;
use App\Models\CedulaApplication;
use App\Models\Concern;
use Tests\TestCase;

class ServiceRequestTest extends TestCase
{
    private const CEDULA = [
        'last_name' => 'Dela Cruz', 'first_name' => 'Juan', 'barangay' => 'Lahug', 'residential_address' => '1 Rizal Street',
        'date_of_birth' => '1990-05-01', 'place_of_birth' => 'Cebu City', 'citizenship' => 'Filipino', 'civil_status' => 'single',
        'profession' => 'Teacher', 'gross_annual_income' => '250000', 'declaration' => '1',
    ];

    private const PERMIT = [
        'business_name' => 'Store', 'business_type' => 'corporation', 'business_barangay' => 'Apas', 'business_address' => '2 Main Road',
        'business_email' => 'store@example.com', 'owner_first_name' => 'Ana', 'owner_last_name' => 'Reyes', 'owner_address' => '3 Main Road',
        'owner_phone' => '0917 123 4567', 'owner_email' => 'ana@example.com', 'business_activity' => 'Retail', 'capitalization' => '5000.50',
        'declaration' => '1',
    ];

    private const CONCERN = [
        'reporter_name' => 'Ben', 'reporter_email' => 'ben@example.com', 'concern_date' => '2026-01-01', 'concern_time' => '08:15',
        'concern_barangay' => 'Tisa', 'concern_description' => 'Broken light',
    ];

    public function test_the_tax_is_worked_out_by_the_server(): void
    {
        $this->post('/services/cedula', [...self::CEDULA, 'community_tax_due' => '1'])->assertRedirectContains('/requests/CT-');

        $this->assertSame('255.00', CedulaApplication::sole()->community_tax_due);
        $this->assertSame(RequestStatus::Pending, CedulaApplication::sole()->status);
    }

    public function test_a_permit_and_a_concern_can_be_sent(): void
    {
        $this->post('/services/business-permit', self::PERMIT)->assertRedirectContains('/requests/BP-');
        $this->post('/services/report-concern', self::CONCERN)->assertRedirectContains('/requests/RC-');

        $this->assertSame('5000.50', BusinessPermit::sole()->capitalization);
        $this->assertSame('normal', Concern::sole()->priority->value);
    }

    public function test_wrong_answers_are_refused(): void
    {
        $this->post('/services/cedula', [...self::CEDULA, 'date_of_birth' => today()->toDateString()])->assertSessionHasErrors('date_of_birth');
        $this->post('/services/cedula', [...self::CEDULA, 'gross_annual_income' => '-1'])->assertSessionHasErrors('gross_annual_income');
        $this->post('/services/cedula', [...self::CEDULA, 'gross_annual_income' => '99999999999'])->assertSessionHasErrors('gross_annual_income');
        $this->post('/services/cedula', [...self::CEDULA, 'declaration' => '0'])->assertSessionHasErrors('declaration');
        $this->post('/services/cedula', [...self::CEDULA, 'barangay' => 'Elsewhere'])->assertSessionHasErrors('barangay');
        $this->post('/services/business-permit', [...self::PERMIT, 'owner_phone' => 'call me'])->assertSessionHasErrors('owner_phone');
        $this->post('/services/report-concern', [...self::CONCERN, 'concern_date' => today()->addDay()->toDateString()])->assertSessionHasErrors('concern_date');
        $this->post('/services/report-concern', [...self::CONCERN, 'website' => 'https://spam.example'])->assertSessionHasErrors('website');

        $this->assertSame(0, CedulaApplication::count() + BusinessPermit::count() + Concern::count());
    }

    public function test_a_citizen_cannot_set_the_status(): void
    {
        $this->post('/services/report-concern', [...self::CONCERN, 'status' => 'resolved', 'priority' => 'urgent', 'reference' => 'RC-1']);

        $concern = Concern::sole();
        $this->assertSame(RequestStatus::Pending, $concern->status);
        $this->assertSame('normal', $concern->priority->value);
        $this->assertNotSame('RC-1', $concern->reference);
    }

    public function test_the_receipt_needs_a_signed_link(): void
    {
        $link = $this->post('/services/report-concern', self::CONCERN)->headers->get('Location');
        $page = $this->get($link)->assertOk();
        $reference = Concern::sole()->reference;

        $this->get($page->viewData('receiptUrl'))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->get("/requests/{$reference}")->assertForbidden();
        $this->get("/requests/{$reference}/receipt")->assertForbidden();

        $this->travel(2)->days();
        $this->get($link)->assertForbidden();
    }

    public function test_tracking_shows_the_status_but_no_personal_details(): void
    {
        $this->post('/services/report-concern', self::CONCERN);
        $reference = Concern::sole()->reference;

        $this->post('/track', ['reference' => strtolower($reference)])->assertOk()->assertSee('Pending')->assertDontSee('Ben')->assertDontSee('Broken light');
        $this->post('/track', ['reference' => 'RC-0000-NOTHING1'])->assertOk()->assertSee('could not find');
    }

    public function test_a_service_can_be_switched_off(): void
    {
        config(['site.services.cedula' => false]);

        $this->get('/services/cedula')->assertNotFound();
        $this->post('/services/cedula', self::CEDULA)->assertNotFound();
        $this->get('/')->assertDontSee('/services/cedula"', false);
    }

    public function test_one_visitor_cannot_flood_the_forms(): void
    {
        foreach (range(1, 10) as $ignored) {
            $this->post('/services/report-concern', self::CONCERN)->assertRedirect();
        }

        $this->post('/services/report-concern', self::CONCERN)->assertTooManyRequests();
    }

    public function test_an_admin_handles_a_request(): void
    {
        $this->post('/services/report-concern', self::CONCERN);
        $concern = Concern::sole();
        $path = "/admin/requests/report-concern/{$concern->id}";
        $this->signIn();

        $this->get('/admin/requests/report-concern?search=BEN&status=pending')->assertOk()->assertSee($concern->reference);
        $this->get('/admin/requests/report-concern?status=resolved')->assertDontSee($concern->reference);
        $this->get($path)->assertOk()->assertSee('8:15 AM');
        $this->get("$path/receipt")->assertOk();

        // "approved" belongs to permits, not to concerns.
        $this->put($path, ['status' => 'approved'])->assertSessionHasErrors('status');
        $this->put($path, ['status' => 'in_progress', 'priority' => 'urgent'])->assertSessionHasNoErrors();
        $this->assertSame(RequestStatus::InProgress, $concern->fresh()->status);

        $this->delete($path)->assertRedirect();
        $this->assertModelMissing($concern);
    }
}
