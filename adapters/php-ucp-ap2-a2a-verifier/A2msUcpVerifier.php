<?php
declare(strict_types=1);

/**
 * A2MS Open-Source Reference Adapter & Verifier (PHP 8.2+ / Zero Dependencies)
 *
 * License: Apache-2.0
 * Author : Özgür Kavoğlu (Hexkod) — AI-to-AI Management System (A2MS)
 *
 * Verifies W3C did:web Ed25519 signatures on UCP manifests (/.well-known/ucp),
 * Proof-Carrying Rule Cartridges (/.well-known/a2ms-cartridge), Proof-of-Reality
 * (/.well-known/a2ms-reality), and builds/signs AP2 CheckoutMandate payloads.
 *
 * Contains ZERO proprietary core, admin, license, or secret files.
 */
final class A2msUcpVerifier
{
    public static function base64UrlDecode(string $input): string|false
    {
        $pad = strlen($input) % 4;
        if ($pad > 0) {
            $input .= str_repeat('=', 4 - $pad);
        }
        return base64_decode(strtr($input, '-_', '+/'), true);
    }

    public static function fetchJson(string $url, array $headers = []): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER     => array_merge(['Accept: application/json'], $headers),
            CURLOPT_USERAGENT      => 'A2MS-OpenVerifier-PHP/4.0',
        ]);
        $raw  = (string)curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        return [
            'ok'     => ($code >= 200 && $code < 300),
            'status' => $code,
            'data'   => json_decode($raw, true) ?: [],
            'raw'    => $raw,
            'error'  => $err,
        ];
    }

    /**
     * Resolves Ed25519 raw 32-byte public key from /.well-known/did.json.
     */
    public static function resolvePublicKey(string $origin): ?string
    {
        $res = self::fetchJson(rtrim($origin, '/') . '/.well-known/did.json');
        if (!$res['ok']) {
            return null;
        }
        $methods = (array)($res['data']['verificationMethod'] ?? []);
        foreach ($methods as $m) {
            $x = (string)($m['publicKeyJwk']['x'] ?? '');
            if ($x !== '') {
                $bin = self::base64UrlDecode($x);
                if ($bin !== false && strlen($bin) === SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES) {
                    return $bin;
                }
            }
        }
        return null;
    }

    /**
     * Verifies a detached Ed25519 proof on a JSON document using the origin's DID public key.
     * In A2MS v4.0.0+, canonical signing covers attribution_proof and payload_bytes (only 'proof' is stripped).
     */
    public static function verifySignedDocument(array $doc, string $publicKeyBin, array $stripKeys = ['proof']): bool
    {
        if (!extension_loaded('sodium')) {
            throw new RuntimeException('PHP libsodium extension is required.');
        }
        $sigB64 = (string)($doc['proof']['signature'] ?? '');
        if ($sigB64 === '') {
            return false;
        }
        $sigBin = base64_decode($sigB64, true);
        if ($sigBin === false || strlen($sigBin) !== SODIUM_CRYPTO_SIGN_BYTES) {
            return false;
        }
        $copy = $doc;
        foreach ($stripKeys as $k) {
            unset($copy[$k]);
        }
        $canonical = (string)json_encode($copy, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return sodium_crypto_sign_verify_detached($sigBin, $canonical, $publicKeyBin);
    }

    /**
     * Builds an Ed25519-signed AP2 CheckoutMandate ready for POST /.well-known/ucp?action=verify_mandate.
     */
    public static function createSignedAp2Mandate(
        string $issuerDid,
        float $amount,
        string $currency = 'TRY',
        int $ttlSeconds = 1800
    ): array {
        $kp = sodium_crypto_sign_keypair();
        $core = [
            'mandate_type' => 'CheckoutMandate',
            'mandate_id'   => 'mnd_' . bin2hex(random_bytes(6)),
            'issuer_did'   => $issuerDid,
            'amount'       => round($amount, 2),
            'currency'     => strtoupper($currency),
            'expires_at'   => gmdate('Y-m-d\TH:i:s\Z', time() + $ttlSeconds),
        ];
        $canon = (string)json_encode($core, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $sig   = sodium_crypto_sign_detached($canon, sodium_crypto_sign_secretkey($kp));

        return $core + [
            'public_key_b64' => base64_encode(sodium_crypto_sign_publickey($kp)),
            'signature_b64'  => base64_encode($sig),
        ];
    }

    /**
     * Calls a JSON-RPC 2.0 MCP tool on the target A2MS origin.
     */
    public static function callMcpTool(string $origin, string $toolName, array $arguments = []): array
    {
        $ch = curl_init(rtrim($origin, '/') . '/api/mcp.php');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_POSTFIELDS     => json_encode([
                'jsonrpc' => '2.0',
                'id'      => 1,
                'method'  => 'tools/call',
                'params'  => ['name' => $toolName, 'arguments' => (object)$arguments],
            ]),
        ]);
        $raw  = (string)curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ['status' => $code, 'response' => json_decode($raw, true) ?: []];
    }
}
