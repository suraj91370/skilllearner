<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppBotService
{
    private const GRAPH_API_VERSION = 'v21.0';

    /**
     * Verify Meta webhook X-Hub-Signature-256 HMAC signature when an App Secret is configured.
     */
    public function verifyWebhookSignature(string $rawBody, ?string $signatureHeader): bool
    {
        $appSecret = trim((string) Setting::get('whatsapp_app_secret', ''));
        if ($appSecret === '') {
            return true;
        }

        if (empty($signatureHeader) || ! str_starts_with($signatureHeader, 'sha256=')) {
            return false;
        }

        $expected = 'sha256='.hash_hmac('sha256', $rawBody, $appSecret);

        return hash_equals($expected, $signatureHeader);
    }

    /**
     * Process incoming Meta WhatsApp Cloud API webhook payload and send automated replies.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, int>
     */
    public function handleWebhookPayload(array $payload): array
    {
        $summary = [
            'processed' => 0,
            'replied' => 0,
            'skipped' => 0,
        ];

        if (Setting::get('whatsapp_cloud_enabled', '0') !== '1') {
            return $summary;
        }

        $entries = $payload['entry'] ?? [];
        if (! is_array($entries)) {
            return $summary;
        }

        foreach ($entries as $entry) {
            $changes = $entry['changes'] ?? [];
            if (! is_array($changes)) {
                continue;
            }

            foreach ($changes as $change) {
                $value = $change['value'] ?? [];
                $messages = $value['messages'] ?? [];
                if (! is_array($messages)) {
                    continue;
                }

                foreach ($messages as $message) {
                    if (! is_array($message)) {
                        continue;
                    }

                    $messageId = (string) ($message['id'] ?? '');
                    if ($messageId !== '' && ! Cache::add("wa_cloud_msg_{$messageId}", true, 300)) {
                        $summary['skipped']++;

                        continue;
                    }

                    $from = preg_replace('/[^0-9]/', '', (string) ($message['from'] ?? ''));
                    $inputText = $this->extractIncomingInput($message);
                    if (empty($from) || $inputText === '') {
                        $summary['skipped']++;

                        continue;
                    }

                    $summary['processed']++;
                    $matchedUser = $this->findUniqueUserByPhone($from);
                    $topic = $this->resolveTopic($inputText);
                    $replyPayload = $this->buildReplyPayload($topic, $inputText, $matchedUser);

                    if ($this->sendMessage($from, $replyPayload)) {
                        $summary['replied']++;
                    }
                }
            }
        }

        return $summary;
    }

    /**
     * Resolve incoming message text or interactive button/list selection ID.
     *
     * @param  array<string, mixed>  $message
     */
    public function extractIncomingInput(array $message): string
    {
        $type = (string) ($message['type'] ?? '');

        if ($type === 'text') {
            return trim((string) ($message['text']['body'] ?? ''));
        }

        if ($type === 'interactive') {
            $interactive = $message['interactive'] ?? [];
            $interactiveType = (string) ($interactive['type'] ?? '');

            if ($interactiveType === 'list_reply') {
                return trim((string) ($interactive['list_reply']['id'] ?? ($interactive['list_reply']['title'] ?? '')));
            }

            if ($interactiveType === 'button_reply') {
                return trim((string) ($interactive['button_reply']['id'] ?? ($interactive['button_reply']['title'] ?? '')));
            }
        }

        if ($type === 'button') {
            return trim((string) ($message['button']['payload'] ?? ($message['button']['text'] ?? '')));
        }

        return '';
    }

    /**
     * Map user input or interactive ID to a structured banking-style menu topic.
     */
    public function resolveTopic(string $input): string
    {
        $normalized = strtolower(trim($input));

        $exactMap = [
            'menu_home' => 'menu',
            'menu_packages' => 'packages',
            'menu_upgrade' => 'upgrade',
            'menu_commission' => 'commission',
            'menu_kyc' => 'kyc_payout',
            'menu_courses' => 'courses_cert',
            'menu_payment' => 'payment_support',
            'menu_account' => 'account_status',
            'menu_agent' => 'agent',
            '0' => 'menu',
            '1' => 'packages',
            '2' => 'upgrade',
            '3' => 'commission',
            '4' => 'kyc_payout',
            '5' => 'courses_cert',
            '6' => 'payment_support',
            '7' => 'account_status',
            '8' => 'agent',
        ];

        if (isset($exactMap[$normalized])) {
            return $exactMap[$normalized];
        }

        if (in_array($normalized, ['hi', 'hii', 'hello', 'hey', 'namaste', 'menu', 'start', 'help', 'info', 'details'], true)) {
            return 'menu';
        }

        if (preg_match('/upgrade|discount|minus|higher|lower/', $normalized)) {
            return 'upgrade';
        }

        if (preg_match('/package|plan|price|rate|cost|basic|growth|advance|premium|infinity/', $normalized)) {
            return 'packages';
        }

        if (preg_match('/commission|commision|active|passive|refer|affiliate|income|tier/', $normalized)) {
            return 'commission';
        }

        if (preg_match('/kyc|payout|withdraw|bank|upi|pan|aadhaar|aadhar/', $normalized)) {
            return 'kyc_payout';
        }

        if (preg_match('/course|video|certificate|watch|download|lesson/', $normalized)) {
            return 'courses_cert';
        }

        if (preg_match('/pay|order|utr|cashfree|pending|login|password|email|otp|verify/', $normalized)) {
            return 'payment_support';
        }

        if (preg_match('/account|status|wallet|balance|earning|profile|my id/', $normalized)) {
            return 'account_status';
        }

        if (preg_match('/agent|human|call|support|talk|chat|contact/', $normalized)) {
            return 'agent';
        }

        return 'fallback';
    }

    /**
     * Build a Meta Cloud API interactive or text message payload for the resolved topic.
     *
     * @return array<string, mixed>
     */
    public function buildReplyPayload(string $topic, string $rawInput, ?User $matchedUser = null): array
    {
        $siteName = (string) Setting::get('site_name', 'SkillLearner');
        $supportEmail = (string) Setting::get('contact_email', 'support@skilllearner.org');
        $displayPhone = Setting::whatsappDisplayNumber();

        if ($topic === 'menu') {
            return $this->buildMainMenuListMessage($siteName, $matchedUser);
        }

        switch ($topic) {
            case 'packages':
                $lines = ["*📦 {$siteName} Packages & Commission Rates:*\n"];
                foreach ($this->getPackagesSnapshot() as $pkg) {
                    $price = number_format((float) $pkg['price'], 0);
                    $active = number_format((float) $pkg['active_income'], 0);
                    $passive = number_format((float) $pkg['passive_income'], 0);
                    $lines[] = "• *{$pkg['name']}*: ₹{$price} (Active: ₹{$active} | Passive: ₹{$passive})";
                }
                $lines[] = "\nHar higher package me pichle sabhi courses unlocked milte hain.";
                $lines[] = 'Plans Link: '.url('/plans');

                return $this->makeButtonOrTextMessage(implode("\n", $lines), [
                    ['id' => 'menu_upgrade', 'title' => 'Upgrade Rules'],
                    ['id' => 'menu_commission', 'title' => 'Commission Info'],
                    ['id' => 'menu_home', 'title' => 'Main Menu'],
                ]);

            case 'upgrade':
                $body = "*🚀 Package Upgrade & Discount Rules:*\n\n"
                    ."1. *Upgrade Price:* Aapke current package ki value naye package ke price me se automatically minus hoti hai — sirf balance pay karna hota hai.\n"
                    ."2. *Upgrade Commission:* Sponsor aur Upline dono ko lower package ka pehle mila hua Active & Passive commission minus ho kar bacha hua difference credit hota hai.\n"
                    ."3. *Example (Basic → Advance):* Basic par Active ₹420 & Passive ₹50 milne ke baad Advance upgrade par ₹1,480 Active aur ₹150 Passive milega.\n\n"
                    .'Upgrade Page: '.url('/plans');

                return $this->makeButtonOrTextMessage($body, [
                    ['id' => 'menu_packages', 'title' => 'All Packages'],
                    ['id' => 'menu_commission', 'title' => 'Commission Info'],
                    ['id' => 'menu_home', 'title' => 'Main Menu'],
                ]);

            case 'commission':
                $body = "*💰 Active (Tier-1) & Passive (Tier-2) Commission:*\n\n"
                    ."• *Active Income (Tier-1):* Direct referral par.\n"
                    ."• *Passive Income (Tier-2):* Direct member ke referral par (strictly 2 levels).\n"
                    ."• *Package Cap:* Commission aapke khud ke active package ke rate tak hi capped hota hai.\n"
                    .'• *Any Upgrade Jump:* Basic se Growth, Advance, Premium ya Infinity kisi par bhi upgrade hone par purana commission minus hokar bacha difference credit hota hai.';

                return $this->makeButtonOrTextMessage($body, [
                    ['id' => 'menu_kyc', 'title' => 'KYC & Payout'],
                    ['id' => 'menu_packages', 'title' => 'Package Rates'],
                    ['id' => 'menu_home', 'title' => 'Main Menu'],
                ]);

            case 'kyc_payout':
                $minPayout = number_format((float) Setting::get('min_payout_amount', '1000'), 0);
                $body = "*🏦 KYC & Payout Withdrawal Guide:*\n\n"
                    ."• *Step 1 (KYC):* Portal me KYC section par PAN/Aadhaar aur Bank/UPI details submit karein.\n"
                    ."• *Step 2 (Payout):* Minimum ₹{$minPayout} wallet balance hone par My Payout se withdrawal request lagayein.\n\n"
                    .'KYC Link: '.url('/kyc')."\n"
                    .'Payout Link: '.url('/my-payout');

                return $this->makeButtonOrTextMessage($body, [
                    ['id' => 'menu_account', 'title' => 'My Account Status'],
                    ['id' => 'menu_agent', 'title' => 'Talk to Agent'],
                    ['id' => 'menu_home', 'title' => 'Main Menu'],
                ]);

            case 'courses_cert':
                $body = "*🎓 My Courses & Certificate:*\n\n"
                    ."• Payment verify hote hi aapke package ke sabhi video lessons *My Course* me unlock ho jate hain.\n"
                    ."• Course ke sabhi videos 100% watch karne ke baad aapka *Dynamic Certificate* (aapke naam & course name ke sath) download ke liye active ho jata hai.\n\n"
                    .'Courses Link: '.url('/my-courses');

                return $this->makeButtonOrTextMessage($body, [
                    ['id' => 'menu_payment', 'title' => 'Payment / Login'],
                    ['id' => 'menu_home', 'title' => 'Main Menu'],
                ]);

            case 'payment_support':
                $body = "*💳 Payment, Order & Login Help:*\n\n"
                    ."• *Cashfree Online Payment:* Payment success hote hi ID & courses turant activate ho jate hain.\n"
                    ."• *Pending / Manual Order:* Agar payment ho gaya hai aur status Pending hai, to apna *Order ID / UTR* aur *Registered Email* yahin bhejein.\n"
                    .'• *Login Portal:* '.url('/login');

                return $this->makeButtonOrTextMessage($body, [
                    ['id' => 'menu_agent', 'title' => 'Contact Support'],
                    ['id' => 'menu_home', 'title' => 'Main Menu'],
                ]);

            case 'account_status':
                if ($matchedUser) {
                    $wallet = number_format((float) ($matchedUser->wallet_balance ?? 0), 2);
                    $total = number_format((float) ($matchedUser->total_earning ?? 0), 2);
                    $passive = number_format((float) ($matchedUser->passive_earning ?? 0), 2);
                    $kyc = ucfirst((string) ($matchedUser->kyc_status ?: 'Pending'));
                    $pkgName = $matchedUser->active_package ?: 'Not Activated';
                    $affId = $matchedUser->affiliate_id ?: 'N/A';

                    $body = "*👤 Your {$siteName} Account Summary:*\n\n"
                        ."• *Name:* {$matchedUser->name}\n"
                        ."• *Affiliate ID:* {$affId}\n"
                        ."• *Active Package:* {$pkgName}\n"
                        ."• *Wallet Balance:* ₹{$wallet}\n"
                        ."• *Total Earning:* ₹{$total} (Passive: ₹{$passive})\n"
                        ."• *KYC Status:* {$kyc}";
                } else {
                    $body = "*👤 Account Status Lookup:*\n\n"
                        ."Aapka WhatsApp number kisi registered account se uniquely match nahi hua.\n"
                        .'Portal par login karke apna dashboard dekhein: '.url('/login');
                }

                return $this->makeButtonOrTextMessage($body, [
                    ['id' => 'menu_upgrade', 'title' => 'Upgrade Options'],
                    ['id' => 'menu_kyc', 'title' => 'KYC & Payout'],
                    ['id' => 'menu_home', 'title' => 'Main Menu'],
                ]);

            case 'agent':
                $body = "*👨‍💻 {$siteName} Support Desk:*\n\n"
                    ."Hamari team aapki sahayata ke liye available hai.\n"
                    ."• *Official WhatsApp:* {$displayPhone}\n"
                    ."• *Support Email:* {$supportEmail}\n\n"
                    .'Kripya apna *Name, Registered Email, aur Order ID / Query* yahin bhejein — hamare executive jald reply karenge.';

                return $this->makeButtonOrTextMessage($body, [
                    ['id' => 'menu_payment', 'title' => 'Payment / Order'],
                    ['id' => 'menu_home', 'title' => 'Main Menu'],
                ]);

            default:
                $preview = mb_substr(trim($rawInput), 0, 80);
                $body = "Namaste! Mujhe aapka message *\"{$preview}\"* mila.\n\n"
                    ."Instant details ke liye *Main Menu* kholen ya *1-8* reply karein:\n"
                    ."1️⃣ Packages & Prices\n"
                    ."2️⃣ Upgrade & Discount\n"
                    ."3️⃣ Commission Rules\n"
                    ."4️⃣ KYC & Payout\n"
                    ."5️⃣ Courses & Certificate\n"
                    ."6️⃣ Payment / Login\n"
                    ."7️⃣ My Account Status\n"
                    .'8️⃣ Support Agent';

                return $this->makeButtonOrTextMessage($body, [
                    ['id' => 'menu_home', 'title' => 'Open Menu'],
                    ['id' => 'menu_packages', 'title' => 'Packages & Price'],
                    ['id' => 'menu_agent', 'title' => 'Support Agent'],
                ]);
        }
    }

    /**
     * Send an outbound WhatsApp Cloud API message to a recipient phone number.
     *
     * @param  array<string, mixed>  $payload
     */
    public function sendMessage(string $toDigits, array $payload): bool
    {
        $phoneNumberId = trim((string) Setting::get('whatsapp_phone_number_id', ''));
        $accessToken = trim((string) Setting::get('whatsapp_access_token', ''));

        if ($phoneNumberId === '' || $accessToken === '') {
            Log::warning('WhatsApp Cloud API credentials are missing; skipping outbound reply.');

            return false;
        }

        $body = array_merge([
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $toDigits,
        ], $payload);

        try {
            $response = Http::withToken($accessToken)
                ->acceptJson()
                ->timeout(10)
                ->post('https://graph.facebook.com/'.self::GRAPH_API_VERSION."/{$phoneNumberId}/messages", $body);

            if (! $response->successful()) {
                Log::warning('WhatsApp Cloud API send failed', [
                    'status' => $response->status(),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('WhatsApp Cloud API exception: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Build the banking-style Meta Interactive List message for the Main Menu.
     *
     * @return array<string, mixed>
     */
    private function buildMainMenuListMessage(string $siteName, ?User $matchedUser): array
    {
        $greeting = $matchedUser ? "Namaste *{$matchedUser->name}*! 👋" : 'Namaste! 👋';
        $pkgLine = ($matchedUser && ! empty($matchedUser->active_package))
            ? "\nAapka Current Package: *{$matchedUser->active_package}*"
            : '';

        return [
            'type' => 'interactive',
            'interactive' => [
                'type' => 'list',
                'header' => [
                    'type' => 'text',
                    'text' => mb_substr("{$siteName} WhatsApp Desk", 0, 60),
                ],
                'body' => [
                    'text' => "{$greeting}\n{$siteName} Official Help Desk me aapka swagat hai.{$pkgLine}\n\nNiche *View Menu* par tap karein ya *1-8* reply karein:",
                ],
                'footer' => [
                    'type' => 'text',
                    'text' => 'Reply 0 anytime for Main Menu',
                ],
                'action' => [
                    'button' => 'View Menu',
                    'sections' => [
                        [
                            'title' => 'Self-Service Options',
                            'rows' => [
                                ['id' => 'menu_packages', 'title' => '1. Packages & Prices', 'description' => 'Basic, Growth, Advance, Premium & Infinity rates'],
                                ['id' => 'menu_upgrade', 'title' => '2. Upgrade & Discount', 'description' => 'Lower package deduction on price & commission'],
                                ['id' => 'menu_commission', 'title' => '3. Active & Passive', 'description' => '2-Tier affiliate income rules & package cap'],
                                ['id' => 'menu_kyc', 'title' => '4. KYC & Payout', 'description' => 'KYC submission & bank/UPI withdrawal steps'],
                                ['id' => 'menu_courses', 'title' => '5. Courses & Cert', 'description' => 'Course unlock & completion certificate info'],
                                ['id' => 'menu_payment', 'title' => '6. Payment & Login', 'description' => 'Cashfree activation, pending UTR & login help'],
                                ['id' => 'menu_account', 'title' => '7. My Account Status', 'description' => 'Check package, wallet balance & KYC status'],
                                ['id' => 'menu_agent', 'title' => '8. Support Agent', 'description' => 'Connect with our support executive'],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Build a Meta Interactive Reply Button message (falling back to text if body exceeds 1024 chars).
     *
     * @param  array<int, array{id: string, title: string}>  $buttons
     * @return array<string, mixed>
     */
    private function makeButtonOrTextMessage(string $body, array $buttons): array
    {
        if (mb_strlen($body) > 1024 || empty($buttons)) {
            return [
                'type' => 'text',
                'text' => [
                    'preview_url' => false,
                    'body' => mb_substr($body, 0, 4096),
                ],
            ];
        }

        $formattedButtons = [];
        foreach (array_slice($buttons, 0, 3) as $btn) {
            $formattedButtons[] = [
                'type' => 'reply',
                'reply' => [
                    'id' => mb_substr($btn['id'], 0, 256),
                    'title' => mb_substr($btn['title'], 0, 20),
                ],
            ];
        }

        return [
            'type' => 'interactive',
            'interactive' => [
                'type' => 'button',
                'body' => ['text' => $body],
                'footer' => ['text' => 'Reply 0 for Main Menu'],
                'action' => ['buttons' => $formattedButtons],
            ],
        ];
    }

    /**
     * Look up a registered user by their last 10 phone digits only when uniquely matched.
     */
    private function findUniqueUserByPhone(string $fromDigits): ?User
    {
        if (strlen($fromDigits) < 10) {
            return null;
        }

        $lastTen = substr($fromDigits, -10);
        $matches = User::query()
            ->where(function ($query) use ($lastTen): void {
                $query->where('phone', 'like', "%{$lastTen}")
                    ->orWhereRaw(
                        "REPLACE(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '(', ''), ')', '') LIKE ?",
                        ["%{$lastTen}"]
                    );
            })
            ->limit(5)
            ->get()
            ->filter(function (User $candidate) use ($lastTen): bool {
                $candidateDigits = preg_replace('/[^0-9]/', '', (string) $candidate->phone);

                return strlen((string) $candidateDigits) >= 10
                    && substr((string) $candidateDigits, -10) === $lastTen;
            })
            ->values();

        return $matches->count() === 1 ? $matches->first() : null;
    }

    /**
     * Retrieve live package pricing and Active/Passive commission snapshot.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getPackagesSnapshot(): array
    {
        try {
            $all = PackageService::getAllPackages();
            if (! empty($all)) {
                return array_values($all);
            }
        } catch (\Throwable $e) {
            // Fallback to static matrix
        }

        return array_values(CommissionService::PACKAGES);
    }
}
