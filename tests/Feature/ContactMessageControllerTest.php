<?php

namespace Tests\Feature;

use App\Mail\InquiryAcknowledged;
use App\Mail\InquiryReceived;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class ContactMessageControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_valid_inquiry_is_saved_and_confirmed(): void
    {
        Mail::fake();
        config(['society.email' => 'info@saep.ph']);
        $response = $this->post(route('contact.store'), [
            'name' => 'Alex Santos', 'email' => 'alex@example.com', 'subject' => 'Membership inquiry',
            'message' => 'Please help me understand the membership application process.', 'id' => 987654,
        ]);

        $response->assertRedirect(route('contact').'#contact-form')->assertSessionHas('contact_received', true);
        $this->assertDatabaseHas('contact_messages', ['name' => 'Alex Santos', 'email' => 'alex@example.com', 'subject' => 'Membership inquiry']);
        $this->assertDatabaseMissing('contact_messages', ['id' => 987654]);
        $this->assertDatabaseCount('contact_messages', 1);
        Mail::assertSent(InquiryReceived::class, fn (InquiryReceived $mail): bool => $mail->hasTo('info@saep.ph') && $mail->inquiry->email === 'alex@example.com');
        Mail::assertSent(InquiryAcknowledged::class, fn (InquiryAcknowledged $mail): bool => $mail->hasTo('alex@example.com'));
        Mail::assertSentCount(2);
        $response->assertSessionMissing('contact_confirmation_failed');
        $this->get(route('contact'))->assertOk()->assertSee('A confirmation email has also been sent to your email address.');
    }

    public function test_required_fields_are_validated_without_saving_a_message(): void
    {
        Mail::fake();
        $response = $this->from(route('contact'))->post(route('contact.store'), []);

        Mail::assertNothingOutgoing();
        $response->assertRedirect(route('contact'))->assertSessionHasErrors([
            'name' => 'Please enter your name.', 'email' => 'Please enter your email address.',
            'subject' => 'Please tell us what your inquiry is about.', 'message' => 'Please write your message.',
        ]);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    #[DataProvider('invalidFields')]
    public function test_invalid_contact_details_are_rejected(string $field, mixed $value): void
    {
        Mail::fake();
        $payload = ['name' => 'Alex Santos', 'email' => 'alex@example.com', 'subject' => 'Membership inquiry', 'message' => 'Please explain the membership application requirements.'];
        $payload[$field] = $value;

        $response = $this->from(route('contact'))->post(route('contact.store'), $payload);

        $response->assertRedirect(route('contact'))->assertSessionHasErrors($field);
        Mail::assertNothingOutgoing();
        $this->assertDatabaseCount('contact_messages', 0);
    }

    /** @return array<string, array{string, mixed}> */
    public static function invalidFields(): array
    {
        return [
            'name too long' => ['name', str_repeat('A', 101)],
            'name with header newline' => ['name', "Alex\r\nBcc: hidden@example.com"],
            'subject with header newline' => ['subject', "Inquiry\r\nBcc: hidden@example.com"],
            'invalid email' => ['email', 'not-an-email'],
            'subject too long' => ['subject', str_repeat('A', 161)],
            'message too short' => ['message', 'Too short'],
            'message too long' => ['message', str_repeat('A', 5001)],
            'unexpected name array' => ['name', ['unexpected']],
            'honeypot filled' => ['website', 'https://example.com'],
        ];
    }

    public function test_old_input_is_escaped_when_validation_fails(): void
    {
        $unsafe = '<script>alert("unsafe")</script>';
        $this->from(route('contact'))->post(route('contact.store'), ['name' => $unsafe, 'email' => 'alex@example.com', 'subject' => 'A question', 'message' => 'Short']);

        $response = $this->get(route('contact'));

        $response->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false)
            ->assertSee('Please include at least 20 characters in your message.');
    }

    public function test_repeated_contact_submissions_are_rate_limited(): void
    {
        Mail::fake();
        $this->freezeTime();
        $payload = ['name' => 'Alex Santos', 'email' => 'alex@example.com', 'subject' => 'A question', 'message' => 'Please explain the society membership application requirements.'];
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('contact.store'), $payload)->assertRedirect();
        }

        $response = $this->post(route('contact.store'), $payload);

        $response->assertTooManyRequests();
        $this->assertDatabaseCount('contact_messages', 5);
        Mail::assertSentCount(10);
    }

    public function test_failed_inquiry_delivery_keeps_form_input_and_does_not_send_an_acknowledgment(): void
    {
        Exceptions::fake();
        config(['society.email' => 'info@saep.ph']);
        Mail::shouldReceive('mailer')->once()->with('smtp')->andReturnSelf();
        Mail::shouldReceive('to')->once()->with('info@saep.ph')->andReturnSelf();
        Mail::shouldReceive('send')->once()->with(Mockery::type(InquiryReceived::class))->andThrow(new TransportException('Private SMTP failure detail'));

        $response = $this->post(route('contact.store'), ['name' => 'Alex Santos', 'email' => 'alex@example.com', 'subject' => 'Membership inquiry', 'message' => 'Please explain the membership application requirements.']);

        $response->assertRedirect(route('contact').'#contact-form')->assertSessionHas('contact_delivery_failed', true)
            ->assertSessionHas('_old_input.email', 'alex@example.com')->assertSessionMissing('contact_received');
        $this->assertDatabaseHas('contact_messages', ['email' => 'alex@example.com']);
        Exceptions::assertReported(TransportException::class);
        $this->get(route('contact'))->assertOk()->assertSee('We could not send your inquiry by email.')->assertDontSee('Private SMTP failure detail');
    }

    public function test_acknowledgment_failure_does_not_ask_a_visitor_to_resubmit_a_delivered_inquiry(): void
    {
        Exceptions::fake();
        config(['society.email' => 'info@saep.ph']);
        Mail::shouldReceive('mailer')->twice()->with('smtp')->andReturnSelf();
        Mail::shouldReceive('to')->once()->with('info@saep.ph')->andReturnSelf();
        Mail::shouldReceive('to')->once()->with('alex@example.com')->andReturnSelf();
        Mail::shouldReceive('send')->once()->with(Mockery::type(InquiryReceived::class))->andReturnNull();
        Mail::shouldReceive('send')->once()->with(Mockery::type(InquiryAcknowledged::class))->andThrow(new TransportException('Confirmation failed'));

        $response = $this->post(route('contact.store'), ['name' => 'Alex Santos', 'email' => 'alex@example.com', 'subject' => 'Membership inquiry', 'message' => 'Please explain the membership application requirements.']);

        $response->assertRedirect(route('contact').'#contact-form')->assertSessionHas('contact_received', true)
            ->assertSessionHas('contact_confirmation_failed', true)->assertSessionMissing('contact_delivery_failed');
        $this->assertDatabaseHas('contact_messages', ['email' => 'alex@example.com']);
        Exceptions::assertReported(TransportException::class);
        $this->get(route('contact'))->assertOk()->assertSee('you do not need to submit your inquiry again.');
    }

    public function test_contact_form_can_redisplay_after_invalid_array_input(): void
    {
        $this->from(route('contact'))->post(route('contact.store'), [
            'name' => ['unexpected'], 'email' => ['unexpected'],
            'subject' => ['unexpected'], 'message' => ['unexpected'],
        ]);

        $response = $this->get(route('contact'));

        $response->assertOk()->assertSee('Please check the following:');
        $this->assertDatabaseCount('contact_messages', 0);
    }
}
