# A2MS v3.0 — Autonomous Web Transaction & Trust Protocols Specification

- **Status:** Open Specification (`v3.0.0`)
- **Category:** AI-to-AI Management System (A2MS)
- **Author:** Özgür Kavoğlu (Hexkod)
- **License:** Apache-2.0

## 1. Proof-Carrying Rule Cartridges (`/.well-known/a2ms-cartridge`)
Exports pricing, tax/VAT, discount, promo code, and eligibility logic as an Ed25519-signed, network-free (`network_required: false`) JSON-Logic document strictly under **10,240 bytes (`< 10 KB`)**. Agents evaluate complex pricing combinations offline and verify authenticity against `/.well-known/did.json`.

## 2. Open-Web Two-Phase Commit (`A2MS-2PC`)
Enables cross-vendor atomic workflows over HTTPS+JSON without blockchain consensus:
- **`INTENT_HOLD`:** Temporary cryptographic lock (default `120s`, scalable by TrustGraph) returning an Ed25519-signed `Hold Receipt`.
- **`ATOMIC_COMMIT`:** Finalizes the hold within TTL (requiring HITL countersignature when linked to a pact) and emits a signed `Commit Receipt`.
- **`AUTO_RELEASE`:** Zero-penalty (`penalty_amount: 0`) automatic release on expiry or cancellation.

## 3. Proof-of-Reality (`A2MS-PoR` — `/.well-known/a2ms-reality`)
A zero-PII hash-chained continuity proof distinguishing genuine businesses from synthetic AI spam using `did:web` key continuity, human edit entropy, anonymized transaction Merkle roots, and corporate identity anchors.

## 4. Deterministic M2M Bargaining (`A2MS-Negotiate`)
Finite-round (`OFFER → COUNTER → BINDING_DEAL`) negotiation where floor prices and capacity curves remain strictly server-side (never leaked into LLM context). Above-threshold discounts MUST escalate to Human-in-the-Loop (HITL) approval before linking to `A2MS-2PC`.

## 5. Decentralized Agent Reputation (`A2MS-TrustGraph`)
Issues zero-PII Ed25519 Good-Citizen Scoped Attestations (`atst_...`) for honest transactions, enabling origins to automatically grant higher rate limits and longer 2PC hold windows while throttling abusive agents.
