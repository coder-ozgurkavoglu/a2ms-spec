# A2MS — AI-to-AI Management System (`a2ms-spec` v3.0.0)

[![DOI](https://zenodo.org/badge/DOI/10.5281/zenodo.25616610.svg)](https://doi.org/10.5281/zenodo.25616610)
[![License](https://img.shields.io/badge/License-Apache_2.0-blue.svg)](LICENSE)

> **Open Protocol Specification for Universal Agent Commerce, ACSP Security & Autonomous Web Transactions**
> **Author & Lead Architect:** [Özgür Kavoğlu](https://hexkod.com/ozgur-kavoglu-executive-cv/) ([ORCID](https://orcid.org/0009-0009-4557-065X)) · **Organization:** [Hexkod](https://hexkod.com) · **License:** Apache-2.0 · **Command Hub:** [hexkod.com/en/m-thn-a2ms/](https://hexkod.com/en/m-thn-a2ms/)

---

## Why A2MS v3.0.0?

**AI-to-AI Management System (A2MS)** bridges the 75%+ of the open web powered by standard PHP/MySQL hosting into the agentic web—without Redis, without blockchain gas fees, and without surrendering data sovereignty to intermediaries.

### v2.0 Foundation (7 Core Layers) + v3.0.0 Protocol Suite
- **Universal Protocol Compiler (`org.a2ms.*` UCP Extensions):** Compiles `/.well-known/ucp` (`https+json`, `mcp`, `a2a` + `org.a2ms.acsp`, `org.a2ms.2pc`, `org.a2ms.negotiate`), `/.well-known/acp.json`, AP2 `CheckoutMandate` / `PaymentMandate` Ed25519 verification, and `x402` headers ([RFC Draft](spec/UCP-EXTENSIONS-ORG-A2MS.md)).
- **ACSP — Agent Content Security Policy:** 3 cryptographic authority zones (`canonical-fact`, non-executable `untrusted-ugc`, deterministic `action-boundary` with mandatory HITL) + `X-A2MS-ACSP` ([Spec](spec/acsp-and-canary-v3.md)).
- **Semantic Delta Stream (`<1 KB`) & Canary Attribution Proof:** Ed25519-signed structural diffs (`/.well-known/a2ms-delta`) and agent-class canary markers + Signed Claim TTL verifiable at `/dogrula/` ([Spec](spec/acsp-and-canary-v3.md)).
- **Autonomous Web Commerce (`v3.0 Phase B`):** `<10 KB` offline JSON-Logic **Proof-Carrying Rule Cartridges** (`/.well-known/a2ms-cartridge`), **Open-Web Two-Phase Commit (`A2MS-2PC`)**, zero-PII **Proof-of-Reality (`A2MS-PoR`)**, server-secret **Deterministic M2M Bargaining (`A2MS-Negotiate`)**, and **Decentralized Agent Reputation (`A2MS-TrustGraph`)** ([Spec](spec/autonomous-commerce-v3.md)).
- **Google AI Ecosystem Reference Bridge:** Zero-dependency PHP UCP/AP2/A2A verifier ([`adapters/php-ucp-ap2-a2a-verifier/`](adapters/php-ucp-ap2-a2a-verifier/)) and Google **Gemini ADK** reference agent ([`demos/gemini-adk/`](demos/gemini-adk/)).

---

## Live Production Benchmarks (`https://hexkod.com` — Hexkod M-THN v3.0.0)

| Metric | Live Verified Result | Details |
|---|---|---|
| **Homepage Mobile PageSpeed** | **100 Performance · 98 Accessibility · 100 Best Practices · 100 SEO** | Google PageSpeed Insights (Dec 28, 2026): FCP `1.2 s`, LCP `1.2 s`, TBT `50 ms`, CLS `0`, Agentic Browsing `4/4` |
| **Homepage Desktop PageSpeed** | **92–95 Performance · 94 Accessibility · 100 Best Practices · 100 SEO** | FCP `0.4 s`, LCP `0.4 s`, CLS `0`, Speed Index `0.9 s`, `0 KB` Three.js |
| **Rule Cartridge & Semantic Delta** | **`1,339 B (< 10 KB)`** & **`397 B (< 1 KB)`** | Offline JSON-Logic + Ed25519 signatures |
| **Markdown Token Reduction** | **85.7% – 88.4% reduction** | Single-URL `Accept: text/markdown` + ACSP + Canary |
| **Live Endpoints (`https://hexkod.com`)** | `/.well-known/ucp`, `acp.json`, `a2ms-delta`, `a2ms-cartridge`, `a2ms-reality`, `/api/mcp.php` (8/8 tools) | Verified live with `A2msUcpVerifier.php` (4/4 PASS) & Gemini ADK (`PoR 100/100`) |

---

## Open Specification vs. Commercial Reference Core

- **Open Specification (`a2ms-spec` — Apache-2.0):** Contains strictly open protocol specifications, RFC drafts, JSON Schemas, minimal standalone Ed25519 verifiers, and Gemini ADK demo code. Zero proprietary core, admin, license, or secret files.
- **Commercial Reference Core (`Hexkod M-THN v3.0.0` — Closed-Source):** Full production engine including Drop-in Sidecar, Fleet & White-Label ROI Hub, 13 modular admin screens, and `M-THN Commerce`. Contact: [info@hexkod.com](mailto:info@hexkod.com) · [https://hexkod.com/en/m-thn-a2ms/](https://hexkod.com/en/m-thn-a2ms/) · [https://hexkod.com/en/m-thn-a2ms/protocols/](https://hexkod.com/en/m-thn-a2ms/protocols/).
