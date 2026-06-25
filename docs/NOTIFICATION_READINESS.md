# MACHO APP Notification Readiness

MACHO APP currently supports in-app alerts. External Email, WhatsApp, SMS, and push/mobile notifications are planned for future work and are not connected in this MVP.

## Current in-app alert system

Alerts are stored as account-scoped `Event` records with:

- severity: `info`, `warning`, or `critical`
- read/acknowledged state through `read_at`
- site and MikroTik context where available
- related record references for scans, faults, or operational actions

Current alert surfaces include the dashboard alert summary, `/alerts`, reports, and navigation unread counts.

## Escalation concepts

Use the existing severity model before adding any provider integration:

- Info: successful scans, setup milestones, routine operational events.
- Warning: scan failed, AP missing, free scan blocked, monitoring scan failed, or plan limit reached.
- Critical: gateway offline, likely chain break, repeated monitoring failure, or urgent fault requiring field response.
- Read/acknowledged/resolved: handled in-app today through existing read state and operational follow-up.

## Future SMS/WhatsApp/email plan

Future channels should start from the existing in-app alert records. Provider work should not invent a separate source of truth.

Planned channel ideas:

- Email alerts: owner/admin/technician operational notifications.
- WhatsApp alerts: field technician escalation where an approved provider is chosen later.
- SMS alerts: critical fallback for urgent gateway/chain issues after cost controls are designed.
- Push/mobile app: future roadmap after web notification policy is stable.

## Provider options to evaluate later

Evaluate providers only when ready to implement real integration:

- Email: existing Laravel mail transport, transactional email provider, or SMTP service.
- SMS: regional SMS aggregator with delivery reporting and cost controls.
- WhatsApp: approved WhatsApp Business provider with template review and opt-in handling.
- Push: mobile app push provider only if a mobile app exists.

No provider keys, tokens, webhooks, or secrets should be committed to the repository.

## Data needed before connecting providers

Avoid adding heavy profile/contact migrations until there is a concrete provider plan. Before integration, define:

- which roles can receive alerts
- verified email/phone fields and opt-in state
- quiet hours and rate limits
- alert severity thresholds per channel
- retry and delivery logging policy
- tenant/account isolation rules
- unsubscribe or disable controls where required

## Security and privacy considerations

- Do not expose MikroTik passwords, router secrets, customer IP details, or private topology in external messages.
- Keep notifications account-scoped.
- Respect role permissions and avoid sending billing/account messages to field-only users.
- Rate-limit noisy alerts to avoid spam and cost surprises.
- Prefer private routing/VPN for MikroTik access; notifications must never imply public SSH exposure is recommended.

## Why no provider is connected yet

The current MVP is deliberately safe: in-app alerts prove the workflow without external costs, secrets, deliverability risk, phone-number storage, WhatsApp template approval, webhook security, or accidental customer messaging.

## Future escalation policy

A first production notification policy should be conservative:

1. Send external messages only for unread warning/critical alerts.
2. Start with critical gateway offline and likely chain-break alerts.
3. Add monitoring scan failure only after duplicate suppression exists.
4. Keep info events in-app only.
5. Let owner/admin users control who receives each channel.
6. Log delivery attempts without storing provider secrets in the database.

## Repository safety

No SMS, WhatsApp, email, or push provider is required for local development. `.env.example` should stay provider-neutral until a real integration sprint is approved.
