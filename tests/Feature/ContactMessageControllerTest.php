<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ContactMessageControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_valid_inquiry_is_saved_and_confirmed(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Alex Santos', 'email' => 'alex@example.com', 'subject' => 'Membership inquiry',
            'message' => 'Please help me understand the membership application process.', 'id' => 987654,
        ]);

        $response->assertRedirect(route('contact').'#contact-form')->assertSessionHas('contact_received', true);
        $this->assertDatabaseHas('contact_messages', ['name' => 'Alex Santos', 'email' => 'alex@example.com', 'subject' => 'Membership inquiry']);
        $this->assertDatabaseMissing('contact_messages', ['id' => 987654]);
        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_required_fields_are_validated_without_saving_a_message(): void
    {
        $response = $this->from(route('contact'))->post(route('contact.store'), []);

        $response->assertRedirect(route('contact'))->assertSessionHasErrors([
            'name' => 'Please enter your name.', 'email' => 'Please enter your email address.',
            'subject' => 'Please tell us what your inquiry is about.', 'message' => 'Please write your message.',
        ]);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    #[DataProvider('invalidFields')]
    public function test_invalid_contact_details_are_rejected(string $field, mixed $value): void
    {
        $payload = ['name' => 'Alex Santos', 'email' => 'alex@example.com', 'subject' => 'Membership inquiry', 'message' => 'Please explain the membership application requirements.'];
        $payload[$field] = $value;

        $response = $this->from(route('contact'))->post(route('contact.store'), $payload);

        $response->assertRedirect(route('contact'))->assertSessionHasErrors($field);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    /** @return array<string, array{string, mixed}> */
    public static function invalidFields(): array
    {
        return [
            'name too long' => ['name', str_repeat('A', 101)],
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
        $this->freezeTime();
        $payload = ['name' => 'Alex Santos', 'email' => 'alex@example.com', 'subject' => 'A question', 'message' => 'Please explain the society membership application requirements.'];
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('contact.store'), $payload)->assertRedirect();
        }

        $response = $this->post(route('contact.store'), $payload);

        $response->assertTooManyRequests();
        $this->assertDatabaseCount('contact_messages', 5);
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
