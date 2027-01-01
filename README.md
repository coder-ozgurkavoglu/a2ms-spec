# A2MS — AI-to-AI Management System (`a2ms-spec` v4.0.0)

[![DOI](https://zenodo.org/badge/DOI/10.5281/zenodo.25718477.svg)](https://doi.org/10.5281/zenodo.25718477)
[![License](https://img.shields.io/badge/License-Apache_2.0-blue.svg)](LICENSE)

> **Open Protocol Specification for the 5-Pillar Agentic Web: Universal Agent Commerce (UCP/ACP/AP2/x402), MCP 2026, ACSP Security, KYB Trust Anchors & Zero-Migration Cloud Sidecar**
> **Author & Lead Architect:** [Özgür Kavoğlu](https://hexkod.com/en/founder/) ([ORCID](https://orcid.org/0009-0009-4557-065X)) · **Organization:** [Hexkod](https://hexkod.com) · **License:** Apache-2.0 · **Command Hub:** [hexkod.com/en/m-thn-a2ms/](https://hexkod.com/en/m-thn-a2ms/) · **Evolution & Proofs:** [hexkod.com/en/m-thn-a2ms/evolution-and-proofs/](https://hexkod.com/en/m-thn-a2ms/evolution-and-proofs/)

---

## Architectural Evolution (`v1.0 → v2.0 → v3.0 → v4.0.0`)

**AI-to-AI Management System (A2MS)** bridges the 75%+ of the open web running on PHP/MySQL, WordPress, Shopify, or custom stacks into the agentic web—without Redis, without blockchain gas fees, and without surrendering data sovereignty.

| Release | Architectural Milestone | Key Protocol Additions |
|---|---|---|
| **v1.0** *(Foundational CMS)* | High-speed PHP/MySQL architecture | 95–99+ PageSpeed, zero-bloat semantic HTML, modular dynamic contracts |
| **v2.0** *(7-Layer A2MS Origin)* | First AI-to-AI Management System | `/.well-known/did.json`, `llms.txt`, `Accept: text/markdown`, MCP server, Ed25519 signing, Truth Ledger |
| **v3.0** *(Universal Protocols & Commerce)* | Autonomous protocol suite (`org.a2ms.*`) | `/.well-known/ucp`, `acp.json`, AP2 mandates, x402, 3-zone ACSP, `<1 KB` Semantic Delta, `<10 KB` Rule Cartridge, `A2MS-2PC`, `A2MS-PoR`, `A2MS-Negotiate`, `A2MS-TrustGraph` |
| **v4.0.0** *(5-Pillar Global Network — Current)* | Zero-migration Edge + MCP 2026 + KYB | **5 Conceptual Pillars**, canonical post-canary Ed25519 signing, **MCP `2026-03-26`** + RFC 9728 OAuth 2.1 metadata, **KYB `VerifiedMerchantCredential`** + `BitstringStatusListCredential`, **AI Drift X-Ray Scanner**, **60-Second Cloud Sidecar**, **Zero-PII AI Attribution → Revenue** |

---

## The 5 Conceptual Pillars of A2MS v4.0.0

1. **Identity, Trust & Sovereign Security (`did:web` + KYB + ACSP):**
   - W3C `did:web` Ed25519 cryptographic identity (`/.well-known/did.json`) with canonical post-canary detached signing (`X-MTHN-Signature` == `proof.signature`).
   - **KYB Merchant Trust Anchor:** `VerifiedMerchantCredential` (MERSİS / VKN / ETBİS / VIES / DNS cross-signature) + instant revocation via `/.well-known/status-list.json` (`BitstringStatusListCredential`).
   - **ACSP (Agent Content Security Policy):** 3-zone prompt-injection isolation (`canonical-fact`, non-executable `untrusted-ugc`, deterministic `action-boundary` with mandatory HITL).
2. **Protocol & Discovery Bridge (UCP · ACP · AP2 · x402 · MCP 2026):**
   - Compiles `/.well-known/ucp` (`org.a2ms.acsp`, `org.a2ms.2pc`, `org.a2ms.negotiate`), `/.well-known/acp.json`, AP2 `CheckoutMandate` / `PaymentMandate`, and `x402` headers ([RFC Draft](spec/UCP-EXTENSIONS-ORG-A2MS.md)).
   - **MCP `2026-03-26` Streamable HTTP** (backward compatible with `2024-11-05`) + RFC 9728 `/.well-known/oauth-protected-resource`.
3. **Zero-Migration Edge & AI Drift Radar:**
   - Platform-agnostic Cloudflare Worker / 1-file connector pattern: `0 ms` passthrough for human visitors, real-time A2MS node compilation for AI agents.
   - **AI Revenue-Loss X-Ray (`Drift Scanner`):** Detects price/claim drift between origin ground truth and LLM answers with signed evidence.
4. **Autonomous B2B CPQ, Bargaining & Settlement:**
   - `<10 KB` offline JSON-Logic **Proof-Carrying Rule Cartridges** (`/.well-known/a2ms-cartridge`) with mandatory server-side `hard_floor_amount`, **Open-Web Two-Phase Commit (`A2MS-2PC`)**, **Proof-of-Reality (`A2MS-PoR`)**, **Deterministic Bargaining (`A2MS-Negotiate`)**, and **Policy-Bounded Auto-Pact**.
   - Direct zero-dependency payment settlement bridge (3D Secure Checkout Form / iFrame) with human-in-the-loop (HITL) contract locking.
5. **Attribution, Fleet Hub & Verifiable ROI:**
   - `<1 KB` Ed25519-signed **Semantic Delta Stream** (`/.well-known/a2ms-delta`), Canary Attribution Proof, zero-PII `a2ms_ref` revenue attribution, and TOFU-paired Fleet Hub telemetry.

---

## Live Production Verification (`https://hexkod.com` — Hexkod M-THN v4.0.0)

Run the included zero-dependency PHP verifier directly against the live reference node:

```bash
php adapters/php-ucp-ap2-a2a-verifier/example_verify_hexkod.php https://hexkod.com
```

| Metric | Live Verified Result | Details |
|---|---|---|
| **Homepage Mobile / Desktop PageSpeed** | **97–100 Performance · 100 Best Practices · 100 SEO** | `LCP 0.3–1.1 s`, `CLS 0`, Agentic Browsing `4/4`, `0 KB` Three.js/Admin JS leak |
| **Canonical Ed25519 Signatures** | **5/5 PASS (`X-MTHN-Signature` == `proof.signature`)** | `/.well-known/ucp`, `acp.json`, `a2ms-delta`, `a2ms-cartridge`, `a2ms-reality` |
| **MCP 2026 & OAuth 2.1 Discovery** | **`2026-03-26` + `8/8` Tools + RFC 9728** | `/api/mcp.php`, `/.well-known/oauth-protected-resource`, `/.well-known/status-list.json` |
| **Markdown Token Reduction** | **85.7% – 88.4% reduction** | Single-URL `Accept: text/markdown` + ACSP + Canary |

---

## Open Specification vs. Commercial Reference Core

- **Open Specification (`a2ms-spec` — Apache-2.0):** Strictly open protocol specifications, RFC drafts, standalone zero-dependency Ed25519 PHP verifier ([`adapters/php-ucp-ap2-a2a-verifier/`](adapters/php-ucp-ap2-a2a-verifier/)), and Google **Gemini ADK** reference agent ([`demos/gemini-adk/`](demos/gemini-adk/)). Contains **zero** proprietary core, admin, license, or secret files.
- **Commercial Reference Core (`Hexkod M-THN v4.0.0` — Closed-Source):** Full production engine including Cloud Sidecar, AI Drift X-Ray, Fleet & White-Label ROI Hub, KYB Trust Anchor UI, and `M-THN Commerce` (iyzico/PayTR). Contact: [info@hexkod.com](mailto:info@hexkod.com) · [https://hexkod.com/en/m-thn-a2ms/](https://hexkod.com/en/m-thn-a2ms/).
