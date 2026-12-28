<?php
declare(strict_types=1);

/**
 * CLI Example: Verify UCP, Rule Cartridge, Proof-of-Reality & AP2 Mandate against an A2MS origin.
 * Usage: php example_verify_hexkod.php https://hexkod.com
 */

require_once __DIR__ . '/A2msUcpVerifier.php';

$origin = rtrim((string)($argv[1] ?? 'https://hexkod.com'), '/');
echo "A2MS Open-Source PHP Verifier -> {$origin}\n";

$pubKey = A2msUcpVerifier::resolvePublicKey($origin);
if ($pubKey === null) {
    fwrite(STDERR, "ERROR: Could not resolve Ed25519 public key from /.well-known/did.json\n");
    exit(1);
}
echo "[OK] Resolved Ed25519 public key from /.well-known/did.json\n";

foreach ([
    'UCP Manifest'       => '/.well-known/ucp',
    'Rule Cartridge'     => '/.well-known/a2ms-cartridge',
    'Proof-of-Reality'   => '/.well-known/a2ms-reality',
] as $label => $path) {
    $res = A2msUcpVerifier::fetchJson($origin . $path);
    $ok  = $res['ok'] && A2msUcpVerifier::verifySignedDocument($res['data'], $pubKey);
    echo ($ok ? '[PASS] ' : '[FAIL] ') . "{$label} ({$path}) HTTP {$res['status']}\n";
}

$mandate = A2msUcpVerifier::createSignedAp2Mandate('did:web:open-verifier.example', 59000.00, 'TRY');
$ch = curl_init($origin . '/.well-known/ucp?action=verify_mandate');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS     => json_encode($mandate),
]);
$mRaw  = (string)curl_exec($ch);
$mCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
$mJson = json_decode($mRaw, true) ?: [];
echo (($mCode === 200 && !empty($mJson['ok']) && !empty($mJson['requires_human_approval'])) ? '[PASS] ' : '[FAIL] ')
    . "AP2 CheckoutMandate Verification (HTTP {$mCode}, HITL=" . (!empty($mJson['requires_human_approval']) ? 'required' : 'no') . ")\n";
