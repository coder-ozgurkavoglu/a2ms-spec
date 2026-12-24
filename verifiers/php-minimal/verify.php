<?php
declare(strict_types=1);

/**
 * A2MS Minimal PHP 8.4+ Reference Verifier (Native libsodium, Zero Dependencies)
 * Usage: php verify.php <domain> <offer_token>
 *
 * Copyright © 2026 Özgür Kavoğlu / Hexkod — Apache-2.0
 */

function b64u_decode(string $data): string
{
    $pad = str_repeat('=', (4 - (strlen($data) % 4)) % 4);
    $raw = base64_decode(strtr($data . $pad, '-_', '+/'), true);
    if ($raw === false) {
        throw new RuntimeException('Invalid base64url input.');
    }
    return $raw;
}

function a2ms_verify_offer_token(string $domain, string $token): array
{
    $parts = explode('.', trim($token), 2);
    if (count($parts) !== 2) {
        return ['valid' => false, 'reason' => 'malformed_token'];
    }
    [$payloadB64u, $sigB64u] = $parts;
    $cleanDomain = preg_replace('#^https?://|/.*$#i', '', $domain);
    $didRaw = @file_get_contents("https://{$cleanDomain}/.well-known/did.json");
    if ($didRaw === false) {
        return ['valid' => false, 'reason' => 'did_fetch_failed'];
    }
    $doc = json_decode($didRaw, true);
    $pubX = '';
    $keyId = '';
    foreach (($doc['verificationMethod'] ?? []) as $vm) {
        if (($vm['publicKeyJwk']['crv'] ?? '') === 'Ed25519' && !empty($vm['publicKeyJwk']['x'])) {
            $pubX = (string)$vm['publicKeyJwk']['x'];
            $keyId = (string)($vm['id'] ?? '');
            break;
        }
    }
    if ($pubX === '') {
        return ['valid' => false, 'reason' => 'no_ed25519_key_in_did'];
    }
    $ok = sodium_crypto_sign_verify_detached(b64u_decode($sigB64u), $payloadB64u, b64u_decode($pubX));
    if (!$ok) {
        return ['valid' => false, 'reason' => 'invalid_signature', 'key_id' => $keyId];
    }
    return [
        'valid'   => true,
        'key_id'  => $keyId,
        'payload' => json_decode(b64u_decode($payloadB64u), true),
    ];
}

if (PHP_SAPI === 'cli' && isset($argv[1], $argv[2])) {
    echo json_encode(a2ms_verify_offer_token($argv[1], $argv[2]), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
}
