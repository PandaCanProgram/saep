<?php

namespace Tests\Feature;

use App\Mail\InquiryAcknowledged;
use App\Mail\InquiryReceived;
use App\Models\ContactMessage;
use Tests\TestCase;

class ContactMailTest extends TestCase
{
    public function test_secretariat_email_contains_the_inquiry_and_replies_to_the_visitor(): void
    {
        config(['mail.from.address' => 'info@saep.ph', 'mail.from.name' => 'SAEP']);
        $inquiry = ContactMessage::factory()->make(['name' => 'Alex Santos', 'email' => 'alex@example.com', 'subject' => 'Membership inquiry', 'message' => "Please explain membership requirements.\nThank you."]);
        $mail = new InquiryReceived($inquiry);

        $mail->assertSeeInHtml('Alex Santos')->assertSeeInHtml('alex@example.com')->assertSeeInHtml('Membership inquiry')
            ->assertSeeInHtml('Please explain membership requirements.')->assertSeeInText('Thank you.')
            ->assertHasReplyTo('alex@example.com', 'Alex Santos');
        $this->assertSame('info@saep.ph', $mail->envelope()->from->address);
        $this->assertSame('New SAEP inquiry: Membership inquiry', $mail->envelope()->subject);
    }

    public function test_visitor_fields_are_escaped_in_the_secretariat_email(): void
    {
        $unsafe = '<script>alert("unsafe")</script>';
        $inquiry = ContactMessage::factory()->make(['name' => $unsafe, 'email' => 'alex@example.com', 'subject' => $unsafe, 'message' => $unsafe]);

        (new InquiryReceived($inquiry))->assertSeeInHtml('&lt;script&gt;', false)->assertDontSeeInHtml($unsafe, false);
    }

    public function test_acknowledgment_confirms_receipt_and_replies_to_the_secretariat(): void
    {
        config(['mail.from.address' => 'info@saep.ph', 'mail.from.name' => 'SAEP', 'society.email' => 'info@saep.ph']);
        $mail = new InquiryAcknowledged;

        $mail->assertSeeInHtml('We received your inquiry')->assertSeeInText('Your inquiry has been received by the SAEP Secretariat.')
            ->assertHasReplyTo('info@saep.ph', 'SAEP Secretariat');
        $this->assertSame('info@saep.ph', $mail->envelope()->from->address);
        $this->assertSame('auto-replied', $mail->headers()->text['Auto-Submitted']);
    }
}
