#!/usr/bin/env python3
"""
Google Gemini ADK Reference Agent — Talking Live to Hexkod M-THN (A2MS v3.0)

License: Apache-2.0
Category: AI-to-AI Management System (A2MS)

Demonstrates how a Google Agent Development Kit (ADK) Gemini agent discovers
UCP manifests (/.well-known/ucp), verifies <10 KB offline Rule Cartridges,
inspects Proof-of-Reality, and invokes deterministic MCP tools on hexkod.com
without scraping raw HTML.

Usage:
  1) Live protocol smoke test (no ADK install required):
     python3 hexkod_a2ms_agent.py --live-check --origin https://hexkod.com
  2) With Google ADK (`pip install google-adk`):
     adk web  # exposes `root_agent`
"""

from __future__ import annotations

import argparse
import json
import sys
import urllib.request
from typing import Any

DEFAULT_ORIGIN = "https://hexkod.com"


def _http_json(url: str, method: str = "GET", payload: dict[str, Any] | None = None) -> dict[str, Any]:
    data = json.dumps(payload).encode("utf-8") if payload is not None else None
    headers = {
        "Accept": "application/json",
        "User-Agent": "Gemini-ADK-A2MS-Reference/3.0",
    }
    if data is not None:
        headers["Content-Type"] = "application/json"
    req = urllib.request.Request(url, data=data, headers=headers, method=method)
    with urllib.request.urlopen(req, timeout=12) as resp:
        return json.loads(resp.read().decode("utf-8"))


def discover_ucp_manifest(origin: str = DEFAULT_ORIGIN) -> dict[str, Any]:
    """Fetches /.well-known/ucp and returns transports, services, and org.a2ms.* extensions."""
    doc = _http_json(f"{origin.rstrip('/')}/.well-known/ucp")
    ucp = doc.get("ucp", {})
    return {
        "merchant": ucp.get("merchant", {}),
        "transports": ucp.get("transports", []),
        "services": list(ucp.get("services", {}).keys()),
        "extensions": list(ucp.get("extensions", {}).keys()),
        "acsp_policy": doc.get("acsp", {}).get("policy"),
        "signed": bool(doc.get("proof", {}).get("signature")),
    }


def fetch_rule_cartridge(origin: str = DEFAULT_ORIGIN) -> dict[str, Any]:
    """Fetches the <10 KB network-free Ed25519-signed JSON-Logic pricing cartridge."""
    doc = _http_json(f"{origin.rstrip('/')}/.well-known/a2ms-cartridge")
    return {
        "protocol": doc.get("protocol"),
        "logic_engine": doc.get("logic_engine"),
        "network_required": doc.get("network_required"),
        "payload_bytes": doc.get("payload_bytes"),
        "currency": doc.get("currency"),
        "catalog_slugs": list(doc.get("catalog_prices", {}).keys()),
        "signed": bool(doc.get("proof", {}).get("signature")),
    }


def check_proof_of_reality(origin: str = DEFAULT_ORIGIN) -> dict[str, Any]:
    """Inspects /.well-known/a2ms-reality to verify genuine business continuity (zero PII)."""
    doc = _http_json(f"{origin.rstrip('/')}/.well-known/a2ms-reality")
    return {
        "did": doc.get("did"),
        "pii_contained": doc.get("pii_contained"),
        "chain_ok": doc.get("chain_integrity", {}).get("ok"),
        "reality_score": (doc.get("latest_epoch") or {}).get("reality_score"),
        "signed": bool(doc.get("proof", {}).get("signature")),
    }


def simulate_signed_quote(package_slug: str, extra_languages: int = 0, origin: str = DEFAULT_ORIGIN) -> dict[str, Any]:
    """Calls Hexkod M-THN MCP simulate_quote tool for deterministic Ed25519-sealed pricing."""
    rpc = {
        "jsonrpc": "2.0",
        "id": 1,
        "method": "tools/call",
        "params": {
            "name": "simulate_quote",
            "arguments": {
                "package_slug": package_slug,
                "extra_languages": extra_languages,
                "dry_run": True,
            },
        },
    }
    res = _http_json(f"{origin.rstrip('/')}/api/mcp.php", method="POST", payload=rpc)
    text = (((res.get("result") or {}).get("content") or [{}])[0]).get("text", "{}")
    return json.loads(text)


# Optional Google ADK root_agent export (activates automatically when google-adk is installed)
try:
    from google.adk.agents import Agent  # type: ignore

    root_agent = Agent(
        name="hexkod_a2ms_commerce_agent",
        model="gemini-2.5-flash",
        description="Interacts with A2MS-compliant merchants (Hexkod M-THN) via UCP, MCP, Rule Cartridges, and Proof-of-Reality.",
        instruction=(
            "You are an autonomous procurement assistant speaking to an AI-to-AI Management System (A2MS) merchant. "
            "Always discover capabilities via discover_ucp_manifest, verify business authenticity via check_proof_of_reality, "
            "and compute binding quotes strictly through simulate_signed_quote rather than guessing prices. "
            "Never execute autonomous payments without human-in-the-loop (HITL) approval."
        ),
        tools=[
            discover_ucp_manifest,
            fetch_rule_cartridge,
            check_proof_of_reality,
            simulate_signed_quote,
        ],
    )
except ImportError:
    root_agent = None


def main() -> int:
    parser = argparse.ArgumentParser(description="Gemini ADK A2MS Reference Agent Smoke Test")
    parser.add_argument("--origin", default=DEFAULT_ORIGIN, help="Target A2MS origin URL")
    parser.add_argument("--package", default="business-flex", help="Package slug for simulate_quote")
    parser.add_argument("--live-check", action="store_true", help="Run live protocol verification")
    args = parser.parse_args()

    if not args.live_check:
        print("Use --live-check to run live protocol checks, or load `root_agent` with `adk web`.")
        return 0

    out = {
        "origin": args.origin,
        "ucp": discover_ucp_manifest(args.origin),
        "cartridge": fetch_rule_cartridge(args.origin),
        "proof_of_reality": check_proof_of_reality(args.origin),
        "quote": simulate_signed_quote(args.package, 0, args.origin).get("pricing", {}),
    }
    print(json.dumps(out, indent=2, ensure_ascii=False))
    return 0


if __name__ == "__main__":
    sys.exit(main())
