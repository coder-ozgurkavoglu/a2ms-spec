# A2MS Single-URL HTTP Content Negotiation Profile (`v1.0.0`)

**RFC Alignment:** RFC 9110 (HTTP Semantics — Content Negotiation) · RFC 8032 (Ed25519) · W3C `did:web`

## 1. Principle: One Canonical URL, Two Worlds
An A2MS node MUST NOT create shadow duplicate URLs (`/ai/...`, `/md/...`) that split search equity or risk cloaking penalties. Instead, every public canonical URL emits `Vary: Accept` and dynamically negotiates representation:

| Client `Accept` Header | Response `Content-Type` | Payload |
|---|---|---|
| `text/html` (Standard browser) | `text/html; charset=utf-8` | Full SSR HTML + JSON-LD + `Vary: Accept` |
| `text/markdown` (or `?format=md`) | `text/markdown; charset=utf-8` | YAML Frontmatter + clean semantic Markdown (~85–95% fewer tokens) |
| `application/json` (or `?format=json`) | `application/json; charset=utf-8` | Structured `KnowledgeNode` JSON + embedded Ed25519 `proof` |

## 2. Mandatory Cryptographic Response Headers
Every negotiated `text/markdown` and `application/json` response MUST include:

```http
HTTP/1.1 200 OK
Vary: Accept
X-MTHN-Key-Id: did:web:example.com#key-1
X-MTHN-Signature: <base64url-ed25519-signature-over-body>
X-MTHN-Receipt-ID: rcpt_20261224_00090
X-MTHN-Chain-Hash: <64-hex-sha256-chain-hash>
```

## 3. Verification Procedure
1. Resolve the publisher's public key from `https://<domain>/.well-known/did.json` matching `X-MTHN-Key-Id`.
2. Decode the Ed25519 public key (`jwk.x`, base64url) and `X-MTHN-Signature` (base64url).
3. Verify the Ed25519 signature directly over the raw response body bytes.
4. Optionally validate `X-MTHN-Receipt-ID` against the origin's Truth Ledger verifier (`/dogrula/` or MCP `verify_receipt`).
