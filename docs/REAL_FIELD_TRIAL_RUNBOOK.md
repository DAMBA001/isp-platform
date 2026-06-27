# MACHO APP Real MikroTik Field Trial Runbook

Use this runbook for the first controlled real MikroTik field trial. The goal is to prove safe read-only discovery, AP candidate validation, physical chain building, and fault-check workflow. Do not configure the customer MikroTik.

## Absolute safety rules

- Do not add MikroTik write/configuration commands.
- Do not touch Hotspot, PPPoE, RADIUS, queues, firewall, NAT, IP pools, bridge ports, scripts, schedulers, or billing systems.
- Use dedicated read-only MikroTik credentials.
- Avoid public SSH exposure where possible; prefer private routing, VPN, jump host, or a locally connected trial laptop.
- Do not record real passwords in notes, screenshots, chat, or docs.
- Treat scan output as evidence, not proven topology.

## 1. Before-site checklist

- [ ] Get operator approval for one test gateway.
- [ ] Confirm this is a field trial, not a production configuration session.
- [ ] Confirm expected site name and location.
- [ ] Estimate expected AP count before scanning.
- [ ] Identify the physical gateway-nearest AP if known.
- [ ] Prepare a blank copy of `docs/FIELD_TRIAL_NOTES_TEMPLATE.md`.
- [ ] Confirm screenshot rules: no passwords, secrets, private customer data, or unrelated routers.
- [ ] Keep `MIKROTIK_SCANNER_MODE=mock` until the actual trial window.

## 2. MikroTik read-only user checklist

Ask the operator to provide or create a least-privilege read-only SSH user according to their RouterOS version and site policy.

- [ ] Username is dedicated to MACHO APP field testing.
- [ ] Password is shared only through the operator’s approved secret process.
- [ ] The account can SSH into the router.
- [ ] The account can run the approved read-only `print` commands.
- [ ] The account cannot change configuration.
- [ ] The account is not an admin account.
- [ ] The account is not a shared billing, Hotspot, PPPoE, RADIUS, or operations account.

Approved read-only command families are documented in `docs/REAL_MIKROTIK_TESTING.md` and checked by:

```bash
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan macho:scanner-check
```

## 3. Laptop/server network checklist

- [ ] MACHO APP server can reach the MikroTik gateway IP over the chosen private path.
- [ ] SSH port is known and approved by the operator.
- [ ] Firewall/VPN/jump-host path is stable for the trial.
- [ ] Public SSH exposure is avoided where possible.
- [ ] The trial operator can open MACHO APP in a browser.
- [ ] The server clock is reasonably correct for scan timestamps.
- [ ] You can return to mock mode after the test.

## 4. `.env` real-mode checklist

Before the trial, keep mock mode:

```env
MIKROTIK_SCANNER_MODE=mock
PYTHON_BINARY=python
```

During the approved real trial window only:

```env
MIKROTIK_SCANNER_MODE=real
PYTHON_BINARY=python
```

After changing `.env`, clear cached config if needed:

```bash
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan config:clear
```

Do not commit `.env`.

## 5. Python and Paramiko checklist

- [ ] Confirm `PYTHON_BINARY` points to the Python executable MACHO APP should use.
- [ ] Confirm Python runs:

```bash
python --version
```

- [ ] Install Paramiko for that same Python:

```bash
python -m pip install paramiko
```

- [ ] Run scanner readiness:

```bash
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan macho:scanner-check
```

Expected result: scanner mode, Python, Paramiko, script path, and read-only command guard are clear. In real mode, the command should print field-trial next steps.

## 6. Test Connection steps

1. Log in as owner/admin or an authorized technician.
2. Open `/setup` or `/sites`.
3. Create/open the trial site.
4. Add one MikroTik gateway only.
5. Enter gateway host/IP, SSH port, read-only username, and password.
6. Press **Test Connection**.
7. Record success/failure and exact safe error message in the notes template.
8. If the test fails, stop and troubleshoot. Do not try to fix the MikroTik by changing router configuration from MACHO APP.

## 7. Scan for APs steps

1. Confirm Test Connection succeeded.
2. Confirm the operator expects a read-only scan.
3. Press **Scan for APs**.
4. Open the scan result page.
5. Record gateway model, RouterOS version, router identity, counts, and scan status.
6. Capture a screenshot of grouped candidates if it does not expose private data.

## 8. AP candidate validation steps

For each candidate, record:

- MAC address
- IP address if visible
- hostname if visible
- vendor
- confidence score
- evidence/reasons
- warning labels
- known physical location
- whether the operator confirms it is an AP, CPE, router, client, or unknown

Validation rules:

- Confirm APs only after matching MAC/IP/location with field knowledge.
- Do not confirm phones, laptops, customer routers, or unrelated clients.
- Leave uncertain devices unconfirmed.
- APs without IPs may still be visible by MAC if the MikroTik bridge table sees them.
- APs behind NAT/router mode may be hidden or represented only by the upstream NAT/router device.

## 9. Chain-building steps

Build chains manually in physical order:

1. Start with the AP physically nearest the MikroTik gateway.
2. Add each downstream AP in actual cable or wireless-backhaul order.
3. Do not use scan order, MAC order, DHCP order, confidence score, or IP order as topology proof.
4. Ask the operator/technician to verify the path.
5. Save the chain.
6. Screenshot the chain map if it does not reveal sensitive data.

## 10. Fault-check steps

1. Open the saved chain.
2. Run **Fault Check**.
3. Record whether the result is healthy, likely break, or uncertain.
4. Record first missing AP, last working AP, and affected downstream APs.
5. Check `/alerts` for any related in-app alert.
6. Check reports after data is created.
7. Do not claim the result proves topology; it guides field inspection.

## 11. Rollback to mock mode

After the field trial, return to mock mode unless real scanning is continuing:

```env
MIKROTIK_SCANNER_MODE=mock
```

Then clear config if needed:

```bash
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan config:clear
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan macho:scanner-check
```

Confirm `/scanner-readiness` shows mock mode.

## 12. Screenshots to capture

Capture only safe screenshots:

- `/scanner-readiness` readiness status
- Test Connection success/failure message
- scan result summary
- grouped AP candidate table
- confirmed AP inventory
- chain map
- fault-check result
- related alert
- relevant report page

Do not capture passwords, `.env`, private credentials, unrelated customer devices, or production secrets.

## 13. Notes to record

Use `docs/FIELD_TRIAL_NOTES_TEMPLATE.md` and record:

- what worked
- what failed
- candidate accuracy
- false positives
- false negatives
- NAT/router-mode blind spots
- APs without IPs
- chain-order confidence
- field technician feedback
- app fixes needed before the next trial

## 14. Troubleshooting quick guide

- Authentication failed: verify host, port, username, password, and read-only user permissions. Do not switch to an admin account unless the operator explicitly approves a separate manual test outside MACHO APP.
- Timeout: check VPN/private route, firewall, gateway IP, SSH port, and local server reachability.
- SSH disabled: ask the operator to confirm SSH availability through their normal process; do not configure it from MACHO APP.
- Old MikroTik KEX/SSH issue: update Paramiko or confirm RouterOS SSH algorithm compatibility with the operator.
- Paramiko missing: run `python -m pip install paramiko` for the configured Python.
- Python path wrong: fix `PYTHON_BINARY`, clear config, and rerun `macho:scanner-check`.
- No bridge hosts: confirm the scanned network segment has bridge host visibility and the read-only user can run the approved bridge host print command.
- APs hidden behind NAT/router mode: expect only the upstream NAT/router device or partial evidence.
- APs without IPs: they may still appear by MAC if bridge host data sees them.

## 15. Stop conditions

Stop the trial if:

- read-only credential safety is unclear
- the operator asks you to configure the MikroTik
- the app would need write/configuration commands to continue
- screenshots would expose secrets
- the network path is unstable enough to risk confusing results
- the customer is not comfortable with the trial scope
