# MACHO APP Investor / Mentor Pitch

## Market problem

Small ISPs and community WiFi operators operate critical last-mile networks with limited tooling. AP failures, gateway health, physical topology, and field work are often managed through disconnected router sessions and informal technician knowledge.

## Target market

Small ISP owner-operators, community WiFi providers, and technician-led teams using MikroTik gateways with multiple downstream APs.

## Why this matters

MikroTik is widely used in cost-sensitive networks, while many operators still need a safer, more approachable operational layer. They need visibility without handing a third party configuration access to customer routers.

## Differentiation

MACHO APP is read-only by design and pairs explainable AP candidate evidence with manually verified physical chain maps. It avoids the risky claim of automatic topology truth while still giving teams practical likely-break guidance.

## MVP readiness

The MVP includes a Laravel SaaS foundation, public landing page, demo account, setup wizard, scanner readiness, AP intelligence, chains, faults, alerts, reports, monitoring, roles, plan limits, and production/GitHub checklists.

## Business model

Subscription capacity tiers for sites, gateways, AP inventory, monitoring, alerts, and reporting. Current pricing surfaces are a direction, not payment integration.

## Risks and mitigations

- Field topology can be ambiguous: require physical validation and avoid overclaiming.
- Real scanner deployment needs safe access: use read-only accounts, private routing/VPN, and readiness checks.
- Customer data is sensitive: retain account scoping, role awareness, secret redaction, and production preflight checks.

## Next milestones

Run controlled field trials, validate technician workflow and AP confidence, refine monitoring/reporting, establish production operations, and convert early operator feedback into product proof.
