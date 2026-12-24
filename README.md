# A2MS — AI-to-AI Management System (`a2ms-spec` v1.0.0)

[![DOI](https://zenodo.org/badge/DOI/10.5281/zenodo.25616611.svg)](https://doi.org/10.5281/zenodo.25616611)

> **Open 7-Layer Protocol Specification for Sovereign, Cryptographically Verifiable, Agent-Ready Web Nodes**
> **Author & Lead Architect:** [Özgür Kavoğlu](https://hexkod.com/ozgur-kavoglu-executive-cv/) · **Organization:** [Hexkod](https://hexkod.com) · **License:** Apache-2.0 · **Canonical Manifesto:** [hexkod.com/en/m-thn-a2ms/](https://hexkod.com/en/m-thn-a2ms/)

---

## Why A2MS? (Post-CMS Infrastructure for the Agentic Web)

Legacy Content Management Systems (CMS) were designed for human browsers and passive HTML scraping. When autonomous AI assistants, search agents, and Agent-to-Agent (A2A) procurement pipelines read websites today, three systemic failures occur:

1. **Unverifiable Hallucinations:** AI models frequently misquote prices, delivery terms, or policies—and publishers have no lightweight, zero-blockchain cryptographic proof of what their origin server actually published.
2. **Token & Bandwidth Waste:** Forcing LLMs to parse 80–150 KB of navigation chrome and CSS wastes context windows and introduces extraction errors.
3. **Platform & CDN Lock-In:** Publishers are pushed into walled-garden bot paywalls or 20–30% marketplace commissions instead of governing AI access and A2A commerce directly from their own origin server.

**A2MS (AI-to-AI Management System)** defines an open, zero-bloat, 7-layer protocol architecture that turns any standard web origin into a cryptographically verifiable knowledge and commerce node.

---

## The 7-Layer A2MS Architecture

| Layer | Name | Protocol Summary | Specification |
|---|---|---|---|
| **01** | **Cryptographic Identity (`Proof`)** | Native Ed25519 + W3C `did:web` (`/.well-known/did.json`) signatures on catalogs, pages, and MCP responses (`X-MTHN-Signature`) | [Content Negotiation Profile](spec/content-negotiation-profile.md) |
| **02** | **Server-Side AI Telemetry (`Radar`)** | Zero-PII, cookie-free observation of AI crawlers, Markdown/JSON reads, AI referrals, and zero-result MCP queries | [Canonical Manifesto](https://hexkod.com/en/m-thn-a2ms/) |
| **03** | **Single-URL HTTP Content Negotiation** | `Vary: Accept` serving SSR HTML to browsers, YAML-frontmatter Markdown (`Accept: text/markdown`) and signed JSON (`Accept: application/json`) on the exact same URL | [Content Negotiation Profile](spec/content-negotiation-profile.md) |
| **04** | **Closed-Loop GEO & Deterministic Quotes** | Human-approved gap closure + deterministic DB-backed `simulate_quote` MCP tool emitting 24h Ed25519-signed tokens | [Truth Receipt Schema](spec/truth-receipt-v1.schema.json) |
| **05** | **Zero-Blockchain Truth Ledger & HITL Pacts** | Append-only SHA-256 + Ed25519 hash chain (`X-MTHN-Receipt-ID`), public hallucination verifier (`/dogrula/`), and Human-in-the-Loop (`propose_agent_pact`) A2A countersigning | [Truth Receipt](spec/truth-receipt-v1.schema.json) · [Agent Pact](spec/agent-pact-v1.schema.json) |
| **06** | **0 ms Live Brief & BYO-AI Bridge** | Zero-LLM-API-cost sealed executive quote cards (`/teklif/`) with single-character tamper alerts and one-click verification in the buyer's own ChatGPT, Claude, or Perplexity | [Minimal Verifiers](verifiers/) |
| **07** | **Sovereign Gate (`HTTP 402`) & Commerce Mesh** | Origin-native 3-tier AI access control (free GEO bots, `X-MTHN-Agent-Key` licensed agents, optional `HTTP 402 Payment Required`) + Ed25519-signed `/.well-known/a2ms-mesh.json` commission-free A2A federation | [HTTP 402 Spec](spec/sovereign-gate-http402.md) · [Commerce Mesh Schema](spec/commerce-mesh-v1.schema.json) |

---

## Verified Reference Benchmarks (`Hexkod M-THN v2.0.0`)

Measured against the production-grade reference core (`PHP 8.4/8.5 + MariaDB + native libsodium`, zero external JS frameworks):

| Metric | Verified Result | Details |
|---|---|---|
| **Markdown Token / Payload Savings** | **88.4% reduction** (`80.5 KB` HTML → `9.3 KB` signed Markdown) | Single-URL `Accept: text/markdown` (`Vary: Accept`) |
| **Public Hallucination Verifier (`/dogrula/`)** | **100/100 Lighthouse Performance · 100 SEO · 0 CLS · 0.6s LCP** | Total payload: **17 KB** |
| **Live Sealed Quote (`/teklif/`)** | **100/100 Mobile / 99 Desktop Performance · 100 SEO · 0 CLS · 0.6s LCP** | Total payload: **22 KB** |
| **Homepage Isolation** | **0 KB Three.js / WebGL · 0 KB Admin CSS/JS · 0 CLS** | Zero bloat on anonymous human traffic |
| **Tamper / Hallucination Rejection** | **100% deterministic rejection** on 1-character token edit | `valid_current` vs `invalid_or_hallucinated` via Ed25519 |
| **Origin-Native Bot Economy** | **`HTTP/1.1 402 Payment Required`** (`A2MS-Sovereign-Gate/1.0`) | Zero CDN/Cloudflare dependency; GEO search bots remain free |
| **MCP Write Protection** | **`HTTP/1.1 429 Too Many Requests` + `Retry-After: 60`** | Strict JSON-RPC 2.0 + `additionalProperties: false` |

> *Note: Production homepage PageSpeed metrics over HTTPS / HTTP/3 / Brotli / LiteSpeed Cache will be appended immediately after live deployment to Verigom.*

---

## Repository Structure

```text
a2ms-spec/
├── LICENSE                             # Apache License 2.0
├── NOTICE                              # Copyright & Turkish Law No. 5846 (FSEK) / Berne notice
├── CITATION.cff                        # Academic & Zenodo DOI citation metadata
├── README.md                           # Specification overview & benchmarks
├── spec/
│   ├── truth-receipt-v1.schema.json    # Hash-chained Truth Ledger & X-MTHN-Receipt-ID schema
│   ├── agent-pact-v1.schema.json       # HITL A2A mutually signed pact schema
│   ├── commerce-mesh-v1.schema.json    # /.well-known/a2ms-mesh.json federation schema
│   ├── sovereign-gate-http402.md       # Origin-native 3-tier AI access & HTTP 402 protocol
│   └── content-negotiation-profile.md  # Single-URL Markdown/JSON + Ed25519 signature profile
└── verifiers/
    ├── cloudflare-worker/index.js      # Zero-dependency WebCrypto Ed25519 edge verifier
    └── php-minimal/verify.php          # Minimal PHP 8.4+ libsodium reference verifier
```

---

## Open Specification vs. Commercial Reference Core

- **Open Specification (`a2ms-spec` — Apache-2.0):** This repository contains only the open protocol documents, JSON Schemas, and minimal standalone Ed25519 verifiers so any developer, CMS, or AI agent can implement and verify A2MS interoperability.
- **Commercial Reference Engine (`Hexkod M-THN` — Closed-Source):** The full production-ready engine—including all 11 toggleable modules, `M-THN Commerce` (product gallery/video, cart, member gate & dynamic auto-locked/emailed contracts), Hybrid AI Approval Queue, 5 industry themes, and Ed25519-licensed deployment tooling—is proprietary and licensed by **Hexkod**.

### Commercial Reference Core & Licensing (`Hexkod M-THN`)
For agency partnerships, hosting integrations, or enterprise licensing of **Hexkod M-THN**:
- **Email:** [info@hexkod.com](mailto:info@hexkod.com)
- **Architecture Hub (EN):** [https://hexkod.com/en/m-thn-a2ms/](https://hexkod.com/en/m-thn-a2ms/)
- **Architecture Hub (TR):** [https://hexkod.com/m-thn-a2ms/](https://hexkod.com/m-thn-a2ms/)
- **Lead Architect:** [Özgür Kavoğlu](https://hexkod.com/ozgur-kavoglu-executive-cv/)
