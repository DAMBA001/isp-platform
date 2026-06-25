# MACHO APP Business Model

MACHO APP is designed for small ISPs, community WiFi operators, estate networks, and field teams that use MikroTik gateways and downstream access points but do not have a full NOC system.

## Target customers

- Small wireless ISPs running one or more MikroTik gateways.
- Community WiFi operators with technicians who need clear field guidance.
- Local network operators who need AP chain visibility without changing customer routers.
- Growing teams that need alerts, reports, and role-aware access before buying enterprise NOC tooling.

## Pricing direction

Pricing is planned as monthly subscription capacity tiers. Payment integration is coming later; the current product surfaces plan limits and upgrade intent only.

| Plan | Positioning | Capacity direction | Best next step |
| --- | --- | --- | --- |
| Starter | First monitored site or safe field trial | 1 site, 1 MikroTik gateway, 20 confirmed APs | Upgrade when continuous monitoring or more capacity is needed |
| Growth ISP | Growing ISP with multiple sites | 3 sites, 3 MikroTik gateways, 50 confirmed APs | Upgrade when reports and larger inventory are needed |
| Pro ISP | Multi-site operator needing management visibility | 10 sites, 5 MikroTik gateways, 200 confirmed APs | Contact sales if higher limits are needed |

## Free scan strategy

The free scan is a trust-building entry point. It lets an operator safely test one MikroTik gateway and see AP candidates, gateway health, and chain-building workflow before committing to a subscription.

The free scan is tied to the MikroTik fingerprint, not just a user email or account. Changing email/account should not bypass protection once a gateway has used its free scan.

## Monthly subscription strategy

Subscriptions unlock continued scanning and monitoring based on plan capacity:

- Starter: safe first site workflow and manual read-only scan experience.
- Growth ISP: continued monitoring and alerts for expanding operations.
- Pro ISP: monitoring, alerts, reporting, and larger operating capacity.

## Payment integration future plan

No live payment integration exists in the current MVP. Future payment work should add a real provider deliberately, with secure webhook verification, clear subscription lifecycle handling, audit logging, and no fake payment buttons.

## Abuse risk and current mitigation

The main abuse risk is repeatedly using free scans by creating new accounts. MACHO APP mitigates this by recording a MikroTik fingerprint and enforcing one free scan per fingerprint. This protection must not be weakened when changing signup, billing, or demo flows.

## Sales model for small ISPs

The practical sales motion is consultative:

1. Show the local/demo account.
2. Run one safe read-only field trial on a customer-approved MikroTik.
3. Confirm AP candidates with the operator.
4. Build a physical AP chain from gateway-nearest AP to downstream APs.
5. Demonstrate fault guidance, monitoring, alerts, and reports.
6. Discuss the right Starter, Growth ISP, or Pro ISP capacity.

## Why read-only MikroTik access matters commercially

Small ISPs already rely on MikroTik for customer access, routing, billing-adjacent workflows, and field operations. A tool that changes router configuration creates operational risk and slows sales. MACHO APP’s commercial promise is visibility first: use dedicated read-only credentials, avoid public SSH exposure where possible, and never change Hotspot, PPPoE, RADIUS, queues, firewall, NAT, IP pools, bridge ports, scripts, schedulers, or billing systems.
