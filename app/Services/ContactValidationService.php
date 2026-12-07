<?php

namespace App\Services;

class ContactValidationService
{
    /**
     * Common fake or mistyped TLDs that should always be rejected.
     *
     * @var list<string>
     */
    private const BLOCKED_TLDS = [
        'invalid',
        'local',
        'localhost',
        'test',
        'example',
        'arpa',
        'con',
        'comm',
        'cmo',
        'ocm',
        'gmial',
    ];

    /**
     * Common disposable or temporary email domains.
     *
     * @var list<string>
     */
    private const DISPOSABLE_DOMAINS = [
        'mailinator.com',
        'yopmail.com',
        'yopmail.fr',
        'yopmail.net',
        'tempmail.com',
        'temp-mail.org',
        'guerrillamail.com',
        'guerrillamail.info',
        '10minutemail.com',
        'trashmail.com',
        'fakeinbox.com',
        'dispostable.com',
        'maildrop.cc',
        'sharklasers.com',
        'getnada.com',
    ];

    /**
     * Common misspelled major email provider domains.
     *
     * @var array<string, string>
     */
    private const TYPO_DOMAINS = [
        'gamil.com' => 'gmail.com',
        'gmial.com' => 'gmail.com',
        'gmal.com' => 'gmail.com',
        'gmaill.com' => 'gmail.com',
        'gnail.com' => 'gmail.com',
        'gmail.con' => 'gmail.com',
        'gmail.co' => 'gmail.com',
        'yaho.com' => 'yahoo.com',
        'yahooo.com' => 'yahoo.com',
        'yhoo.com' => 'yahoo.com',
        'outlok.com' => 'outlook.com',
        'hotmal.com' => 'hotmail.com',
        'hotmial.com' => 'hotmail.com',
    ];

    /**
     * Known dummy repeated/sequential 10-digit numbers to block.
     *
     * @var list<string>
     */
    private const DUMMY_PHONES = [
        '0000000000',
        '1111111111',
        '2222222222',
        '3333333333',
        '4444444444',
        '5555555555',
        '6666666666',
        '7777777777',
        '8888888888',
        '9999999999',
        '1234567890',
        '0123456789',
    ];

    /**
     * Validate an email address strictly (format, TLD, typo/disposable check, and optional DNS MX/A lookup).
     *
     * @return array{valid: bool, normalized: string, message: ?string}
     */
    public static function validateEmail(?string $email, bool $checkDns = true): array
    {
        $normalized = strtolower(trim((string) $email));

        if ($normalized === '') {
            return [
                'valid' => false,
                'normalized' => '',
                'message' => 'Kripya apna valid Email Address dalein.',
            ];
        }

        if (str_contains($normalized, '..') || filter_var($normalized, FILTER_VALIDATE_EMAIL) === false) {
            return [
                'valid' => false,
                'normalized' => $normalized,
                'message' => 'Email address ka format sahi nahi hai. Kripya valid Email ID dalein.',
            ];
        }

        if (! preg_match('/^[a-z0-9](?:[a-z0-9._%+\-]*[a-z0-9])?@[a-z0-9](?:[a-z0-9\-]*(?:\.[a-z0-9\-]+)+)$/i', $normalized)) {
            return [
                'valid' => false,
                'normalized' => $normalized,
                'message' => 'Email address valid nahi hai. Kripya sahi domain ke sath valid Email ID dalein.',
            ];
        }

        $parts = explode('@', $normalized, 2);
        $domain = $parts[1] ?? '';
        $domainLabels = explode('.', $domain);
        $tld = end($domainLabels) ?: '';

        if (! preg_match('/^[a-z]{2,15}$/i', $tld) || in_array($tld, self::BLOCKED_TLDS, true)) {
            return [
                'valid' => false,
                'normalized' => $normalized,
                'message' => "Email domain '.{$tld}' valid nahi hai. Kripya active email address dalein.",
            ];
        }

        if (isset(self::TYPO_DOMAINS[$domain])) {
            $suggested = self::TYPO_DOMAINS[$domain];

            return [
                'valid' => false,
                'normalized' => $normalized,
                'message' => "Email domain '{$domain}' galat lag raha hai. Kya aapka matlab '{$suggested}' tha?",
            ];
        }

        if (in_array($domain, self::DISPOSABLE_DOMAINS, true)) {
            return [
                'valid' => false,
                'normalized' => $normalized,
                'message' => 'Temporary/disposable email ID allowed nahi hai. Kripya apni real email ID dalein.',
            ];
        }

        if ($checkDns && ! app()->runningUnitTests() && function_exists('checkdnsrr')) {
            if (@checkdnsrr('gmail.com', 'MX')) {
                $hasDns = @checkdnsrr($domain, 'MX') || @checkdnsrr($domain, 'A');
                if (! $hasDns) {
                    return [
                        'valid' => false,
                        'normalized' => $normalized,
                        'message' => "Email domain '{$domain}' active nahi hai (DNS/MX record nahi mila). Kripya valid email ID dalein.",
                    ];
                }
            }
        }

        return [
            'valid' => true,
            'normalized' => $normalized,
            'message' => null,
        ];
    }

    /**
     * Validate a phone / WhatsApp number (10-digit Indian mobile 6-9xxxxxxxxx, or valid international E.164).
     *
     * @return array{valid: bool, normalized: string, message: ?string}
     */
    public static function validatePhone(?string $phone): array
    {
        $raw = trim((string) $phone);

        if ($raw === '') {
            return [
                'valid' => false,
                'normalized' => '',
                'message' => 'Kripya valid Mobile / WhatsApp number dalein.',
            ];
        }

        $compact = preg_replace('/[\s\-\(\)\.]+/', '', $raw) ?? '';

        if (! preg_match('/^\+?\d+$/', $compact)) {
            return [
                'valid' => false,
                'normalized' => $raw,
                'message' => 'Mobile number me sirf digits (ya + country code) hi valid hain.',
            ];
        }

        $tenDigitIndian = null;

        if (str_starts_with($compact, '+91')) {
            $tenDigitIndian = substr($compact, 3);
        } elseif (! str_starts_with($compact, '+') && strlen($compact) === 12 && str_starts_with($compact, '91')) {
            $tenDigitIndian = substr($compact, 2);
        } elseif (! str_starts_with($compact, '+') && strlen($compact) === 11 && str_starts_with($compact, '0')) {
            $tenDigitIndian = substr($compact, 1);
        } elseif (! str_starts_with($compact, '+') && strlen($compact) === 10) {
            $tenDigitIndian = $compact;
        }

        if ($tenDigitIndian !== null) {
            if (! preg_match('/^[6-9]\d{9}$/', $tenDigitIndian) || in_array($tenDigitIndian, self::DUMMY_PHONES, true)) {
                return [
                    'valid' => false,
                    'normalized' => $raw,
                    'message' => 'Kripya valid 10-digit mobile number dalein (6, 7, 8, ya 9 se shuru hone wala).',
                ];
            }

            return [
                'valid' => true,
                'normalized' => $raw,
                'message' => null,
            ];
        }

        // Allow valid international E.164 numbers (non-+91, 10 to 15 digits total)
        if (str_starts_with($compact, '+') && preg_match('/^\+[1-9]\d{9,14}$/', $compact)) {
            $digitsOnly = ltrim($compact, '+');
            if (preg_match('/^(\d)\1{7,}$/', $digitsOnly)) {
                return [
                    'valid' => false,
                    'normalized' => $raw,
                    'message' => 'Kripya ek valid aur active mobile number dalein.',
                ];
            }

            return [
                'valid' => true,
                'normalized' => $raw,
                'message' => null,
            ];
        }

        return [
            'valid' => false,
            'normalized' => $raw,
            'message' => 'Mobile number valid nahi hai. Kripya sahi 10-digit number (ya +country code ke sath) dalein.',
        ];
    }
}

