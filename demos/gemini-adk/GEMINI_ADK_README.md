# Google Gemini ADK Reference Demo (A2MS v3.0)

This lightweight reference agent connects Google's **Agent Development Kit (ADK)** to any **AI-to-AI Management System (A2MS)** publisher (such as `https://hexkod.com`) using:
- `/.well-known/ucp` (`org.a2ms.acsp`, `org.a2ms.2pc`, `org.a2ms.negotiate`)
- `/.well-known/a2ms-cartridge` (`< 10 KB` signed JSON-Logic rules)
- `/.well-known/a2ms-reality` (zero-PII Proof-of-Reality)
- `/api/mcp.php` (`simulate_quote` deterministic Ed25519 pricing)

## Quick Start
```bash
# 1. Zero-dependency live smoke test
python3 hexkod_a2ms_agent.py --live-check --origin https://hexkod.com

# 2. Run inside Google Gemini ADK
pip install google-adk
export GOOGLE_API_KEY="your-key"
adk web
```
