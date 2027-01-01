# RFC Draft: `org.a2ms.*` Universal Commerce Protocol (UCP) Extensions

- **Status:** Draft Specification (`v4.0-rfc-02`)
- **Category:** AI-to-AI Management System (A2MS)
- **Author:** Özgür Kavoğlu (Hexkod)
- **License:** Apache-2.0
- **Discovery Surfaces:** `GET /.well-known/ucp`, `GET /.well-known/oauth-protected-resource`, `GET /.well-known/status-list.json`

## 1. Abstract
This specification defines three reverse-DNS extensions under the `org.a2ms.*` namespace for Google & Shopify Universal Commerce Protocol (`UCP`) manifests (`/.well-known/ucp`). Together, they add cryptographic content-boundary enforcement (`org.a2ms.acsp`), cross-site atomic transaction locking (`org.a2ms.2pc`), and deterministic server-secret bargaining with offline rule verification (`org.a2ms.negotiate`) without requiring blockchain networks or third-party custodians.

## 2. Cryptographic Identity Prerequisite
Every publisher advertising `org.a2ms.*` extensions MUST publish an Ed25519 `OKP` JSON Web Key at `/.well-known/did.json` (`did:web:<domain>#key-1`) and attach a detached Ed25519 `proof` object (`alg`, `kid`, `signed_at`, `signature`) to machine responses.

## 3. Extension: `org.a2ms.acsp` (Agent Content Security Policy)
Prevents indirect prompt injection by partitioning every machine-readable response into three authority zones:

| Zone | Authority | Execution Rule |
|---|---|---|
| `canonical-fact` | Origin `did:web` Ed25519 signed + TTL | Authoritative publisher data |
| `untrusted-ugc` | Third-party / user content | `executable: false`, `MUST_IGNORE_IMPERATIVES` |
| `action-boundary` | Origin deterministic policy | Enforces `hitl_required` on binding actions; `autonomous_payment_allowed: false` |

HTTP responses MUST emit:
```http
X-A2MS-ACSP: v=1; did=did:web:example.com; zones=canonical-fact,untrusted-ugc,action-boundary; ugc-exec=deny; hitl=required; ttl=86400
```

## 4. Extension: `org.a2ms.2pc` (Open-Web Two-Phase Commit)
Enables atomic multi-vendor agent workflows over standard HTTPS+JSON:
- **`INTENT_HOLD`:** Places a cryptographic temporary hold (default `120s`, scalable by `A2MS-TrustGraph`) returning an Ed25519-signed `Hold Receipt`.
- **`ATOMIC_COMMIT`:** Finalizes the hold within TTL (and after HITL countersignature when required), returning a signed `Commit Receipt`.
- **`AUTO_RELEASE`:** Automatic zero-penalty release (`penalty_amount: 0`) upon timeout or explicit cancellation.

## 5. Extension: `org.a2ms.negotiate` (Cartridges, Reality & Bargaining)
Advertises four interoperable machine surfaces:
1. **Proof-Carrying Rule Cartridge (`/.well-known/a2ms-cartridge`):** `< 10 KB`, `network_required: false`, Ed25519-signed JSON-Logic pricing/discount/eligibility rules.
2. **Proof-of-Reality (`/.well-known/a2ms-reality`):** Zero-PII hash-chained evidence of key continuity, human edit entropy, and anonymized transaction Merkle roots.
3. **Semantic Delta Stream (`/.well-known/a2ms-delta`):** `< 1 KB` per-item Ed25519-signed structural change stream.
4. **Deterministic Bargaining Endpoint (`/api/a2ms_negotiate.php`):** Finite-round `OFFER → COUNTER → BINDING_DEAL` (or `PENDING_HITL` above threshold) with strictly server-side floor/capacity policies.

## 6. v4.0.0 Additions: Canonical Signing, MCP 2026 & KYB Trust Anchors
- **Canonical Post-Canary Signing:** Publishers MUST attach `attribution_proof` before canonical JSON serialization and compute the detached Ed25519 signature over the complete document excluding only `proof`. `X-MTHN-Signature` MUST equal `proof.signature`.
- **MCP `2026-03-26` + RFC 9728:** Streamable HTTP MCP servers SHOULD advertise OAuth 2.1 protected resource metadata at `/.well-known/oauth-protected-resource` while maintaining backward compatibility with `2024-11-05`.
- **KYB `VerifiedMerchantCredential` & Revocation:** Merchants MAY publish W3C Verifiable Credentials anchored to national trade/tax registries (MERSİS, VKN, ETBİS, VIES, DNS) with instant revocation via `/.well-known/status-list.json` (`BitstringStatusListCredential`).

## 7. Security & Human-in-the-Loop (HITL) Guarantees
- Autonomous payment capture MUST default to `false`.
- AP2 `CheckoutMandate` / `PaymentMandate` payloads verified at `POST /.well-known/ucp?action=verify_mandate` MUST require human approval (`requires_human_approval: true`) before financial settlement.
- Rule Cartridges MUST enforce a server-side `hard_floor_amount` that cannot be overridden by client parameters.
