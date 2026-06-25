# MACHO APP Demo Script

## Before you begin

Run `php artisan macho:seed-demo` in a local/demo environment. Sign in with `demo@macho.test` / `password`. These credentials and the seeded data are local/demo-only; never use them in production.

## 2-minute pitch

MACHO APP gives small ISP and community WiFi operators one operational view of a MikroTik gateway and the APs behind it. Instead of guessing from customer complaints, operators can see gateway health, detect AP candidates from approved read-only data, confirm real AP inventory, enter physical chain order, and focus technicians on likely break points. It does not configure customer routers: field teams use dedicated read-only credentials and validate physical topology themselves.

## 5-minute product walkthrough

| Route | What to say | Problem solved |
| --- | --- | --- |
| `/` | “This is the public positioning: safe operational visibility for small ISPs.” | Explains the product before login. |
| `/login` | “This local demo uses fictional data only.” | Shows controlled account access. |
| `/dashboard` | “The NOC view shows network posture, progress, health, alerts, scans, and faults.” | Avoids scattered operational context. |
| `/setup` | “A new operator follows a safe path from site to fault check.” | Reduces onboarding complexity. |
| `/sites` | “Each site anchors its gateway, scans, APs, and chains.” | Organizes a distributed network. |
| Site detail | “Test connection and Scan for APs are safe operational steps.” | Starts discovery from the gateway, not each AP. |
| Scan result | “Candidates have confidence and evidence, but require field verification.” | Prevents blind AP confirmation. |
| AP inventory | “Confirmed APs become trusted operational inventory.” | Creates a maintainable source of truth. |
| Chain map | “Physical order is entered from gateway-nearest AP outward.” | Makes downstream fault analysis possible. |
| `/faults` | “Fault checks identify likely break points, not guaranteed topology.” | Focuses technician time. |
| `/alerts` | “Alerts surface issues requiring attention.” | Prioritizes operations. |
| `/reports` | “Reports turn activity into reviewable operational evidence.” | Supports management and customer follow-up. |
| `/billing` | “Plans express product capacity; this demo has no payment flow.” | Shows SaaS direction safely. |
| `/team` | “Roles keep operational changes accountable.” | Supports team operations. |
| `/scanner-readiness` | “Real mode is read-only and must pass readiness checks first.” | Makes scanner safety visible. |

## 10-minute technical walkthrough

1. Start at `/scanner-readiness`: show mock versus real mode, approved read-only commands, Python/Paramiko checks, and dedicated read-only credential guidance.
2. Open site detail and explain that MACHO APP connects to one MikroTik gateway rather than publicly exposing every AP.
3. Open a scan result: explain bridge/DHCP/ARP evidence, confidence reasons, client/router/unknown grouping, and field verification.
4. Confirm that physical chain order is never inferred automatically. Open a chain map and explain gateway-nearest to downstream order.
5. Run through fault, alert, report, role, and deployment-readiness surfaces. Emphasize account scoping and no MikroTik write/configuration behavior.

## Route sequence

`/` → `/login` → `/dashboard` → `/setup` → `/sites` → site detail → scan result → `/access-points` → chain map → `/faults` → `/alerts` → `/reports` → `/billing` → `/team` → `/scanner-readiness`

For route-specific IDs, choose the seeded demo site, scan, and chain from the preceding page.
