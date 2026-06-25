# MACHO APP Sales FAQ

## Will this change my MikroTik configuration?

No. MACHO APP is built around a read-only scanner workflow. It does not configure MikroTiks and does not change Hotspot, PPPoE, RADIUS, queues, firewall, NAT, IP pools, bridge ports, scripts, schedulers, or billing systems.

## Does it affect Centipid or billing systems?

No direct integration is included in this MVP. MACHO APP does not modify billing systems and should not be described as a Centipid integration. It is focused on read-only gateway/AP visibility, AP confirmation, chains, faults, alerts, reports, and team workflow.

## Do I need to expose SSH publicly?

Avoid public SSH exposure where possible. A safer field setup is private routing, VPN, jump host, or another controlled access path approved by the operator. If SSH access is used, use a dedicated read-only MikroTik user.

## Can I use read-only credentials?

Yes. Dedicated read-only credentials are the recommended setup. Do not use administrator or shared billing credentials for scanner access.

## Does it work without IPs on APs?

It can still find AP candidates from read-only MikroTik evidence such as bridge, DHCP, ARP, MAC/vendor, and traffic clues, but AP candidates require field verification. If APs have no management IPs, confidence may be lower and technicians should confirm MAC, location, and physical path.

## What if APs are behind NAT or router mode?

MACHO APP may see the upstream router/NAT device instead of every downstream AP/client. The app should not claim the topology is automatically proven. Operators should use field verification and build physical chains manually from the gateway-nearest AP to downstream APs.

## Can technicians use it?

Yes, role-aware team access exists. Technicians can use operational views intended for field work, while billing and account management stay restricted by role.

## What happens after the free scan?

The free scan is one per MikroTik fingerprint. Creating a new email/account should not bypass the fingerprint protection. Continued scanning and monitoring require the appropriate subscription plan when payments are connected later.

## Is mobile app or WhatsApp coming?

Those are future possibilities, not current MVP features. The current product is a responsive web app with alerts and operational views. Any WhatsApp or mobile work should be added later without overclaiming current availability.
