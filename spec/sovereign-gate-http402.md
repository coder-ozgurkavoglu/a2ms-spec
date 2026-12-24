# A2MS Sovereign Gate — Origin-Native 3-Tier AI Access & HTTP 402 Profile

**Protocol Identifier:** `A2MS-Sovereign-Gate/1.0`
**Status:** Stable (`v1.0.0`)

## 1. Design Goal
Publishers should never be forced to surrender bot-access governance to third-party CDN paywalls or choose between total AI invisibility (`Disallow: /`) and uncompensated bulk training scrapes. **A2MS Sovereign Gate** runs directly on the origin server using a 3-tier classification model.

## 2. Three-Tier Access Model

### Tier 1 — Free GEO & Citation Bots (Always Allowed)
Verified search, citation, and live user-assist crawlers (`OAI-SearchBot`, `Claude-SearchBot`, `PerplexityBot`, `Googlebot`, `Applebot`, `Bingbot`) pass freely with full access to HTML, negotiated Markdown/JSON, `llms.txt`, and `/.well-known/did.json`.

### Tier 2 — Licensed Commercial Agents (`X-MTHN-Agent-Key`)
Commercial partners presenting a valid `X-MTHN-Agent-Key` HTTP header (verified against SHA-256 hashes stored at the origin; plaintext keys are never persisted) receive elevated MCP and content-negotiation rate limits.

### Tier 3 — Bulk Training & Unlicensed Scrapers (`off` | `monitor` | `enforce_402`)
Matched bulk training bots (default configurable list: `CCBot`, `Bytespider`, etc.) are evaluated according to the origin policy:
- **`monitor` (Default Safe Mode):** Request is logged anonymously (zero PII) to server-side telemetry and allowed through.
- **`enforce_402` (Origin-Native Bot Economy):** Origin responds with `HTTP/1.1 402 Payment Required` and a machine-readable JSON contract:

```http
HTTP/1.1 402 Payment Required
Content-Type: application/json; charset=utf-8
Cache-Control: no-store
```

```json
{
  "protocol": "A2MS-Sovereign-Gate/1.0",
  "status": 402,
  "reason": "Bulk training / commercial scraping requires an active M-THN Agent Key. Free discovery endpoints remain open.",
  "agent_detected": "Bytespider",
  "did": "did:web:hexkod.com",
  "free_endpoints": [
    "/llms.txt",
    "/.well-known/did.json",
    "/.well-known/a2ms-mesh.json"
  ],
  "license_terms": "https://hexkod.com/.well-known/a2ms-mesh.json",
  "license_contact": "mailto:info@hexkod.com",
  "agent_key_header": "X-MTHN-Agent-Key"
}
```
