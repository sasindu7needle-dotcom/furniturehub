<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    public function test_contact_page_is_available(): void
    {
        $this->get('/contact-us')->assertOk()->assertSee('Tell us about your project');
    }

    public function test_contact_form_requires_valid_information(): void
    {
        $this->from('/contact-us')->post('/contact-us', [])->assertRedirect('/contact-us')->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_contact_form_can_be_submitted(): void
    {
        Mail::fake();

        $this->post('/contact-us', [
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone' => '0112345678',
            'subject' => 'Furniture consultation',
            'message' => 'I would like to discuss a custom furniture project.',
        ])->assertRedirect('/contact-us')->assertSessionHas('status');
    }

    public function test_newsletter_form_validates_and_submits(): void
    {
        Mail::fake();

        $this->from('/shop')->post('/newsletter', [
            'newsletter_email' => 'subscriber@example.com',
        ])->assertRedirect('/shop')->assertSessionHas('newsletter_status');

        $this->from('/shop')->post('/newsletter', [
            'newsletter_email' => 'invalid-email',
        ])->assertRedirect('/shop')->assertSessionHasErrors('newsletter_email');
    }
}
