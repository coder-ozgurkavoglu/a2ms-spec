/**
 * A2MS Minimal Edge Verifier — Cloudflare Worker (Zero Dependencies)
 * Verifies any A2MS origin's Ed25519 X-MTHN-Signature or offer_token
 * directly against the publisher's W3C did:web (/.well-known/did.json).
 *
 * Copyright © 2026 Özgür Kavoğlu / Hexkod — Apache-2.0
 */

function b64uToBytes(str) {
  const pad = '='.repeat((4 - (str.length % 4)) % 4);
  const b64 = (str + pad).replace(/-/g, '+').replace(/_/g, '/');
  const bin = atob(b64);
  const out = new Uint8Array(bin.length);
  for (let i = 0; i < bin.length; i++) out[i] = bin.charCodeAt(i);
  return out;
}

async function fetchDidPublicKey(domain) {
  const clean = domain.replace(/^https?:\/\//i, '').replace(/\/.*$/, '');
  const resp = await fetch(`https://${clean}/.well-known/did.json`, {
    headers: { Accept: 'application/json' },
  });
  if (!resp.ok) throw new Error(`did.json HTTP ${resp.status}`);
  const doc = await resp.json();
  const vm = (doc.verificationMethod || []).find(
    m => m?.publicKeyJwk?.crv === 'Ed25519' && m?.publicKeyJwk?.x
  );
  if (!vm) throw new Error('No Ed25519 verificationMethod found in did.json');
  return {
    keyId: vm.id,
    key: await crypto.subtle.importKey(
      'raw',
      b64uToBytes(vm.publicKeyJwk.x),
      { name: 'Ed25519' },
      false,
      ['verify']
    ),
  };
}

export async function verifyA2msToken(domain, offerToken) {
  const parts = String(offerToken || '').split('.');
  if (parts.length !== 2) return { valid: false, reason: 'malformed_token' };
  const [payloadB64u, sigB64u] = parts;
  const { keyId, key } = await fetchDidPublicKey(domain);
  const ok = await crypto.subtle.verify(
    { name: 'Ed25519' },
    key,
    b64uToBytes(sigB64u),
    new TextEncoder().encode(payloadB64u)
  );
  if (!ok) return { valid: false, reason: 'invalid_signature', keyId };
  const payload = JSON.parse(new TextDecoder().decode(b64uToBytes(payloadB64u)));
  return { valid: true, keyId, payload };
}

export default {
  async fetch(request) {
    const url = new URL(request.url);
    const domain = url.searchParams.get('domain') || 'hexkod.com';
    const token = url.searchParams.get('token') || '';
    if (!token) {
      return Response.json(
        { ok: false, usage: '?domain=hexkod.com&token=<offer_token>' },
        { status: 400 }
      );
    }
    try {
      const result = await verifyA2msToken(domain, token);
      return Response.json(result, { status: result.valid ? 200 : 422 });
    } catch (err) {
      return Response.json({ valid: false, error: err.message }, { status: 502 });
    }
  },
};
