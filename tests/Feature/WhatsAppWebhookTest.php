<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class WhatsAppWebhookTest extends TestCase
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

    public function test_meta_webhook_verification_challenge_succeeds_and_rejects_bad_token(): void
    {
        Setting::set('whatsapp_verify_token', 'my-secret-verify-token');

        $okResponse = $this->get('/webhook/whatsapp?hub.mode=subscribe&hub.verify_token=my-secret-verify-token&hub.challenge=987654321');
        $okResponse->assertOk();
        $okResponse->assertSeeText('987654321');

        $badResponse = $this->get('/webhook/whatsapp?hub.mode=subscribe&hub.verify_token=wrong-token&hub.challenge=987654321');
        $badResponse->assertStatus(403);
    }

    public function test_webhook_enforces_hmac_signature_when_app_secret_is_configured(): void
    {
        Http::fake();
        Setting::set('whatsapp_cloud_enabled', '1');
        Setting::set('whatsapp_app_secret', 'test-meta-app-secret');

        $payload = [
            'entry' => [[
                'changes' => [[
                    'value' => [
                        'messages' => [[
                            'id' => 'wamid.sig.'.Str::random(8),
                            'from' => '919876543210',
                            'type' => 'text',
                            'text' => ['body' => 'Hi'],
                        ]],
                    ],
                ]],
            ]],
        ];
        $json = json_encode($payload);

        $invalidSigResponse = $this->call(
            'POST',
            '/webhook/whatsapp',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_X-Hub-Signature-256' => 'sha256=invalidsignature',
            ],
            $json
        );
        $invalidSigResponse->assertStatus(403);

        $validSig = 'sha256='.hash_hmac('sha256', (string) $json, 'test-meta-app-secret');
        Setting::set('whatsapp_phone_number_id', '123456789012345');
        Setting::set('whatsapp_access_token', 'test-permanent-token');

        $validResponse = $this->call(
            'POST',
            '/webhook/whatsapp',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_X-Hub-Signature-256' => $validSig,
            ],
            $json
        );

        $validResponse->assertOk();
        $validResponse->assertJsonPath('summary.replied', 1);
    }

    public function test_sending_hi_triggers_interactive_banking_menu_and_deduplicates_retries(): void
    {
        Http::fake([
            'https://graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.out.1']]], 200),
        ]);

        Setting::set('whatsapp_cloud_enabled', '1');
        Setting::set('whatsapp_app_secret', '');
        Setting::set('whatsapp_phone_number_id', '555666777888');
        Setting::set('whatsapp_access_token', 'EAAG-test-token');

        $user = User::factory()->create([
            'name' => 'Rahul Sharma',
            'phone' => '9811223344',
            'active_package' => 'Advance Package',
            'affiliate_id' => 'SL-RAHUL99',
            'wallet_balance' => 1480,
            'total_earning' => 1900,
            'passive_earning' => 150,
            'kyc_status' => 'approved',
        ]);

        $msgId = 'wamid.hi.'.Str::random(10);
        $payload = [
            'entry' => [[
                'changes' => [[
                    'value' => [
                        'messages' => [[
                            'id' => $msgId,
                            'from' => '919811223344',
                            'type' => 'text',
                            'text' => ['body' => 'Hi'],
                        ]],
                    ],
                ]],
            ]],
        ];

        $resp = $this->postJson('/webhook/whatsapp', $payload);
        $resp->assertOk();
        $resp->assertJsonPath('summary.replied', 1);

        // Retry with same message ID should be skipped
        $retryResp = $this->postJson('/webhook/whatsapp', $payload);
        $retryResp->assertOk();
        $retryResp->assertJsonPath('summary.skipped', 1);
        $retryResp->assertJsonPath('summary.replied', 0);

        Http::assertSentCount(1);
        Http::assertSent(function (HttpClientRequest $request) use ($user): bool {
            $data = $request->data();

            return str_contains($request->url(), '/555666777888/messages')
                && $data['to'] === '919811223344'
                && ($data['type'] ?? '') === 'interactive'
                && ($data['interactive']['type'] ?? '') === 'list'
                && str_contains($data['interactive']['body']['text'] ?? '', $user->name)
                && count($data['interactive']['action']['sections'][0]['rows'] ?? []) === 8;
        });
    }

    public function test_menu_replies_for_packages_upgrade_and_account_status_return_dynamic_details(): void
    {
        Http::fake([
            'https://graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.out.2']]], 200),
        ]);

        Setting::set('whatsapp_cloud_enabled', '1');
        Setting::set('whatsapp_app_secret', '');
        Setting::set('whatsapp_phone_number_id', '555666777888');
        Setting::set('whatsapp_access_token', 'EAAG-test-token');

        $user = User::factory()->create([
            'name' => 'Priya Verma',
            'phone' => '+91 98223 34455',
            'active_package' => 'Basic Package',
            'affiliate_id' => 'SL-PRIYA55',
            'wallet_balance' => 420.50,
            'total_earning' => 470.50,
            'passive_earning' => 50.00,
            'kyc_status' => 'approved',
        ]);

        // 1. Tap interactive list row for Packages (menu_packages)
        $this->postJson('/webhook/whatsapp', [
            'entry' => [[
                'changes' => [[
                    'value' => [
                        'messages' => [[
                            'id' => 'wamid.pkg.'.Str::random(8),
                            'from' => '919822334455',
                            'type' => 'interactive',
                            'interactive' => [
                                'type' => 'list_reply',
                                'list_reply' => ['id' => 'menu_packages', 'title' => '1. Packages & Prices'],
                            ],
                        ]],
                    ],
                ]],
            ]],
        ])->assertOk()->assertJsonPath('summary.replied', 1);

        // 2. Reply '2' for Upgrade rules
        $this->postJson('/webhook/whatsapp', [
            'entry' => [[
                'changes' => [[
                    'value' => [
                        'messages' => [[
                            'id' => 'wamid.upg.'.Str::random(8),
                            'from' => '919822334455',
                            'type' => 'text',
                            'text' => ['body' => '2'],
                        ]],
                    ],
                ]],
            ]],
        ])->assertOk()->assertJsonPath('summary.replied', 1);

        // 3. Reply '7' for My Account Status
        $this->postJson('/webhook/whatsapp', [
            'entry' => [[
                'changes' => [[
                    'value' => [
                        'messages' => [[
                            'id' => 'wamid.acc.'.Str::random(8),
                            'from' => '919822334455',
                            'type' => 'text',
                            'text' => ['body' => '7'],
                        ]],
                    ],
                ]],
            ]],
        ])->assertOk()->assertJsonPath('summary.replied', 1);

        $recorded = Http::recorded();
        $this->assertCount(3, $recorded);

        $pkgBody = $recorded[0][0]->data()['interactive']['body']['text'] ?? '';
        $this->assertStringContainsString('Basic Package', $pkgBody);
        $this->assertStringContainsString('Infinity Package', $pkgBody);

        $upgradeBody = $recorded[1][0]->data()['interactive']['body']['text'] ?? '';
        $this->assertStringContainsString('Upgrade Price', $upgradeBody);
        $this->assertStringContainsString('1,480', $upgradeBody);

        $accountBody = $recorded[2][0]->data()['interactive']['body']['text'] ?? '';
        $this->assertStringContainsString($user->name, $accountBody);
        $this->assertStringContainsString('SL-PRIYA55', $accountBody);
        $this->assertStringContainsString('420.50', $accountBody);
    }

    public function test_admin_settings_saves_meta_cloud_config_and_preserves_existing_secrets(): void
    {
        $admin = User::factory()->create([
            'role' => 'super_admin',
            'payment_status' => 'paid',
        ]);

        $this->actingAs($admin)->post('/admin/settings/general', [
            'site_name' => 'SkillLearner',
            'contact_whatsapp' => '+91 70394 94362',
            'whatsapp_bot_enabled' => '1',
            'whatsapp_cloud_enabled' => '1',
            'whatsapp_phone_number_id' => '998877665544',
            'whatsapp_verify_token' => 'verify-tok-123',
            'whatsapp_access_token' => 'EAAG-SECRET-TOKEN',
            'whatsapp_app_secret' => 'meta-app-secret-xyz',
        ])->assertRedirect();

        $this->assertSame('1', Setting::get('whatsapp_cloud_enabled'));
        $this->assertSame('998877665544', Setting::get('whatsapp_phone_number_id'));
        $this->assertSame('verify-tok-123', Setting::get('whatsapp_verify_token'));
        $this->assertSame('EAAG-SECRET-TOKEN', Setting::get('whatsapp_access_token'));
        $this->assertSame('meta-app-secret-xyz', Setting::get('whatsapp_app_secret'));

        // Save again with empty password inputs -> secrets must NOT be wiped
        $this->actingAs($admin)->post('/admin/settings/general', [
            'site_name' => 'SkillLearner',
            'contact_whatsapp' => '+91 70394 94362',
            'whatsapp_bot_enabled' => '1',
            'whatsapp_cloud_enabled' => '1',
            'whatsapp_phone_number_id' => '998877665544',
            'whatsapp_verify_token' => 'verify-tok-123',
            'whatsapp_access_token' => '',
            'whatsapp_app_secret' => '',
        ])->assertRedirect();

        $this->assertSame('EAAG-SECRET-TOKEN', Setting::get('whatsapp_access_token'));
        $this->assertSame('meta-app-secret-xyz', Setting::get('whatsapp_app_secret'));
    }
}
