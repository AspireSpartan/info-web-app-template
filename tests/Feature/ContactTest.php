<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    private const MESSAGE = ['name' => 'Ann', 'email' => 'ann@example.com', 'subject' => 'Hi', 'message' => 'Text'];

    public function test_a_message_is_saved_and_emailed(): void
    {
        Mail::fake();
        config(['site.notify_email' => 'office@example.com']);

        $this->post('/contact-us', self::MESSAGE)->assertRedirect('/contact-us')->assertSessionHas('success');

        $this->assertSame('Ann', ContactMessage::sole()->name);
        Mail::assertSent(fn (ContactMessageReceived $mail) => $mail->hasTo('office@example.com') && $mail->hasReplyTo('ann@example.com'));
    }

    public function test_the_message_is_kept_when_the_email_fails(): void
    {
        config(['site.notify_email' => 'office@example.com', 'mail.default' => 'smtp', 'mail.mailers.smtp.port' => 1]);

        $this->post('/contact-us', self::MESSAGE)->assertSessionHas('success');

        $this->assertSame(1, ContactMessage::count());
    }

    public function test_no_email_is_sent_without_an_address(): void
    {
        Mail::fake();

        $this->post('/contact-us', self::MESSAGE)->assertSessionHas('success');

        Mail::assertNothingSent();
    }
}
