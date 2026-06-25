# MACHO APP Mobile and PWA Readiness

MACHO APP is a mobile-friendly web app for field technicians, ISP operators, and admins. It is not a native mobile app, and it does not perform offline monitoring or offline MikroTik scanning.

## Current mobile support

The app is designed to work on smartphones, tablets, and low-end field laptops:

- responsive public landing, login, and register pages
- mobile navigation menu for authenticated users
- card-based dashboard summaries
- responsive tables with contained horizontal scrolling where dense data must remain visible
- wrapped action buttons for Test Connection, Scan for APs, Confirm AP, alerts, reports, and billing actions
- readable MAC/IP values and long operational labels
- chain maps that stack vertically on small screens
- reduced-motion support for users who prefer less animation

## PWA metadata status

The project includes lightweight PWA metadata:

- `public/manifest.webmanifest`
- `public/macho-icon.svg`
- mobile browser theme color
- app name and short name
- standalone display metadata

This is PWA metadata readiness only. No service worker is registered in this sprint.

## Offline behavior

What can work without a network connection:

- browser may display already-loaded static assets from normal browser cache
- the app icon/name may appear in install prompts depending on browser support

What does not work offline:

- login
- dashboard data
- Test Connection
- Scan for APs
- monitoring scans
- alerts
- reports
- MikroTik field checks

The MACHO APP server must be running for monitoring and scanner workflows. A phone browser cannot scan MikroTik devices while the server is off.

## Push notifications

Push notifications are not active. SMS, WhatsApp, email, and mobile push providers are not connected yet. Current alerts are in-app only. Future notification work should follow `docs/NOTIFICATION_READINESS.md`.

## Recommended browser usage

For field use:

- use a modern Chrome, Edge, Safari, or Firefox mobile browser
- avoid private browsing if you want install-style behavior
- keep the server reachable over a secure private route/VPN where possible
- do not expose MikroTik SSH publicly just to use the app
- use dedicated read-only MikroTik credentials for real field trials

## Field technician notes

On phones, technicians should be able to:

- open the site detail page
- press Test Connection
- press Scan for APs
- review scan result candidates
- confirm APs only after matching MAC/IP/location in the field
- read the chain map from gateway-nearest AP to downstream APs
- review alerts and likely fault points
- open scanner readiness guidance before real MikroTik tests

## Future mobile roadmap

Possible future work:

- service worker for safe static-asset caching only
- install prompt guidance
- native app shell if field usage proves it is necessary
- push notifications after provider/security policy is approved
- technician-focused mobile task queue

Any future service worker must not cache authenticated HTML, scan results, alerts, reports, customer topology, secrets, or MikroTik credentials.
