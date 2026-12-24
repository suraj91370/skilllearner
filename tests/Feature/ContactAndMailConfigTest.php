<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use App\Models\Setting;
use App\Services\EmailNotificationService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactAndMailConfigTest extends TestCase
{
    use DatabaseTransactions;

    private ?string $originalSettingsJson = null;

    protected function setUp(): void
    {
        parent::setUp();

        $path = storage_path('app/settings.json');
        $this->originalSettingsJson = File::exists($path) ? File::get($path) : null;
    }

    protected function tearDown(): void
    {
        $path = storage_path('app/settings.json');
        if ($this->originalSettingsJson !== null) {
            File::put($path, $this->originalSettingsJson);
        } elseif (File::exists($path)) {
            File::delete($path);
        }

        Cache::flush();

        parent::tearDown();
    }

    public function test_contact_form_dispatches_contact_inquiry_email(): void
    {
        Mail::fake();
        Setting::set('contact_email', 'support@skilllearner.org');

        $response = $this->post('/contact', [
            'name' => 'Rahul Sharma',
            'email' => 'rahul@example.com',
            'phone' => '9876543210',
            'subject' => 'Package Inquiry',
            'message' => 'Please share course details.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail): bool {
            return $mail->hasTo('support@skilllearner.org')
                && $mail->hasReplyTo('rahul@example.com')
                && $mail->senderName === 'Rahul Sharma'
                && $mail->inquirySubject === 'Package Inquiry';
        });
    }

    public function test_configured_mail_from_settings_are_applied(): void
    {
        Setting::set('mail_from_address', 'custom-support@skilllearner.org');
        Setting::set('mail_from_name', 'SkillLearner Helpdesk');

        EmailNotificationService::applyConfiguredMailFrom();

        $this->assertSame('custom-support@skilllearner.org', config('mail.from.address'));
        $this->assertSame('SkillLearner Helpdesk', config('mail.from.name'));
    }
}
