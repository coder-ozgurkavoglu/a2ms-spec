# A2MS v3.0 — ACSP, Semantic Delta Stream & Canary Attribution Proof Specification

- **Status:** Open Specification (`v3.0.0`)
- **Category:** AI-to-AI Management System (A2MS)
- **Author:** Özgür Kavoğlu (Hexkod)
- **License:** Apache-2.0

## 1. ACSP — Agent Content Security Policy
Every machine-readable response (Markdown, JSON, MCP, UCP) MUST emit the HTTP header:
```http
X-A2MS-ACSP: v=1; did=did:web:<domain>; zones=canonical-fact,untrusted-ugc,action-boundary; ugc-exec=deny; hitl=required; ttl=86400
```
Responses are partitioned into three cryptographic authority zones:
- **`canonical-fact`:** Publisher-signed facts and pricing bound by Ed25519 signature and TTL.
- **`untrusted-ugc`:** Third-party reviews/comments marked `executable: false` (`MUST_IGNORE_IMPERATIVES`) to neutralize indirect prompt injection.
- **`action-boundary`:** Deterministic boundary declaring read-only tools vs. HITL-mandatory binding actions (`autonomous_payment_allowed: false`).

## 2. Semantic Delta Stream (`/.well-known/a2ms-delta`)
Instead of forcing AI crawlers to re-fetch entire HTML documents when a price or policy changes, publishers emit Ed25519-signed structural diffs where each delta item MUST stay strictly under **1,024 bytes (`< 1 KB`)**.

## 3. Canary & Attribution Proof + Signed Claim TTL
Publishers embed deterministic, readability-preserving agent-class canary markers (`cnry_YYYYMMDD_<12hex>`) alongside HTTP headers `X-A2MS-Canary-ID`, `X-A2MS-Agent-Class`, and `X-A2MS-Claim-TTL`. Public verifiers (`/dogrula/` or MCP `verify_receipt`) return deterministic provenance states: `valid_current`, `expired_ttl`, or `invalid_or_hallucinated`.
