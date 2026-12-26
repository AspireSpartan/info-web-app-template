<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    public function test_no_admin_route_works_without_signing_in(): void
    {
        $checked = 0;

        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with($route->uri(), 'admin')) {
                continue;
            }

            $path = strtr($route->uri(), ['{record}' => '1', '{type}' => 'cedula', '{page}' => 'home', '{message}' => '1']);

            foreach (array_diff($route->methods(), ['HEAD']) as $method) {
                $this->call($method, $path)->assertRedirect('/sign-in');
                $checked++;
            }
        }

        $this->assertGreaterThan(70, $checked);
    }

    public function test_an_admin_signs_in_and_out(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);

        $this->post('/sign-in', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/sign-in', ['email' => $user->email, 'password' => 'secret123'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->get('/sign-in')->assertRedirect('/admin');

        $this->post('/sign-out')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_guessing_passwords_is_slowed_down(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);

        foreach (range(1, 5) as $ignored) {
            $this->post('/sign-in', ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post('/sign-in', ['email' => $user->email, 'password' => 'secret123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_a_forgotten_password_can_be_reset(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $answer = $this->post('/forgot-password', ['email' => 'nobody@example.com'])->getSession()->get('success');
        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('success', $answer);

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $mail) use ($user) {
            $this->get("/reset-password/{$mail->token}?email={$user->email}")->assertOk();
            $this->post('/reset-password', [
                'token' => $mail->token, 'email' => $user->email, 'password' => 'brandnew1', 'password_confirmation' => 'brandnew1',
            ])->assertRedirect('/sign-in');

            return true;
        });

        $this->assertTrue(Hash::check('brandnew1', $user->fresh()->password));
    }

    public function test_a_broken_email_setup_does_not_show_who_has_an_account(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.port' => 1]);

        $this->post('/forgot-password', ['email' => User::factory()->create()->email])->assertRedirect()->assertSessionHas('success');
    }

    public function test_the_account_page_needs_the_current_password(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);
        $change = ['name' => 'New', 'email' => 'new@example.com', 'password' => 'brandnew1', 'password_confirmation' => 'brandnew1'];

        $this->actingAs($user)->put('/admin/profile', [...$change, 'current_password' => 'wrong'])->assertSessionHasErrors('current_password');
        $this->actingAs($user)->put('/admin/profile', [...$change, 'current_password' => 'secret123'])->assertSessionHasNoErrors();

        $this->assertSame('new@example.com', $user->fresh()->email);
        $this->assertTrue(Hash::check('brandnew1', $user->fresh()->password));
        $this->get('/admin/profile')->assertOk();
    }
}
