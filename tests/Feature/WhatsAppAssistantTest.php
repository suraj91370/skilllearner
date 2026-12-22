<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class WhatsAppAssistantTest extends TestCase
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

    public function test_whatsapp_assistant_renders_on_public_pages_with_configured_number(): void
    {
        Setting::set('whatsapp_bot_enabled', '1');
        Setting::set('contact_whatsapp', '+91 98765 43210');

        $response = $this->get('/plans');

        $response->assertOk();
        $response->assertSee('id="sklWaLauncher"', false);
        $response->assertSee('id="sklWaWidget"', false);
        $response->assertSee('919876543210');
        $response->assertSee('Packages & Prices', false);
    }

    public function test_whatsapp_assistant_is_hidden_on_admin_routes_and_when_disabled(): void
    {
        Setting::set('whatsapp_bot_enabled', '1');

        $admin = User::factory()->create([
            'role' => 'super_admin',
            'payment_status' => 'paid',
        ]);

        $adminResponse = $this->actingAs($admin)->get('/admin');
        $adminResponse->assertOk();
        $adminResponse->assertDontSee('id="sklWaWidget"', false);

        Setting::set('whatsapp_bot_enabled', '0');

        $plansResponse = $this->get('/plans');
        $plansResponse->assertOk();
        $plansResponse->assertDontSee('id="sklWaWidget"', false);
    }

    public function test_super_admin_can_toggle_whatsapp_assistant_in_settings(): void
    {
        $admin = User::factory()->create([
            'role' => 'super_admin',
            'payment_status' => 'paid',
        ]);

        $response = $this->actingAs($admin)->post('/admin/settings/general', [
            'site_name' => 'SkillLearner',
            'contact_whatsapp' => '+91 91234 56789',
            'whatsapp_bot_enabled' => '1',
        ]);

        $response->assertRedirect();
        $this->assertSame('1', Setting::get('whatsapp_bot_enabled'));
        $this->assertSame('+91 91234 56789', Setting::get('contact_whatsapp'));

        $disableResponse = $this->actingAs($admin)->post('/admin/settings/general', [
            'site_name' => 'SkillLearner',
            'contact_whatsapp' => '+91 91234 56789',
        ]);

        $disableResponse->assertRedirect();
        $this->assertSame('0', Setting::get('whatsapp_bot_enabled'));
    }
}
