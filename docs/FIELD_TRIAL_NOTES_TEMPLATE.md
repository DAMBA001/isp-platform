# MACHO APP Field Trial Notes Template

Do not record real passwords, secrets, private keys, or admin credentials in this file.

## Trial summary

- Date:
- Operator/company:
- Field technician:
- MACHO APP operator:
- Site name:
- Site location:
- Trial goal:
- Scanner mode used:

## MikroTik gateway

- MikroTik model:
- RouterOS version:
- Router identity:
- Gateway IP:
- SSH port:
- LAN subnet:
- Access path used: local / VPN / private route / jump host / other
- Public SSH exposure avoided? yes / no / notes:
- Read-only user verified? yes / no / notes:

## Expected network

- Expected AP count:
- Expected chain(s):
- Expected gateway-nearest AP:
- Known NAT/router-mode APs or CPEs:
- Known APs without management IPs:

## Test Connection

- Test Connection result:
- Error message if failed:
- Troubleshooting tried:
- Fix needed before next test:

## Scan for APs

- Scan result URL or ID:
- Scan status:
- Detected AP candidates:
- High-confidence AP candidates:
- Medium-confidence AP candidates:
- Client devices:
- Router/gateway-like devices:
- Unknown devices:
- Ignored devices:

## Candidate validation

| MAC | IP | Hostname | Vendor | Confidence | App category | Field-verified role | Location | Confirmed? | Notes |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| | | | | | | | | | |

## Confirmed APs

- Confirmed AP count:
- Confirmed AP names/MACs:
- APs left unconfirmed:
- Reason unconfirmed:

## Missing or hidden devices

- Missing expected APs:
- Unknown devices needing review:
- NAT/router-mode blind spots:
- APs without IPs but visible by MAC:
- APs not visible in bridge/DHCP/ARP evidence:

## Chain order

- Chain name:
- Physical order from gateway-nearest AP to downstream APs:
  1.
  2.
  3.
  4.
- Who verified physical order:
- Confidence in chain order: high / medium / low
- Notes:

## Fault Check

- Fault-check result:
- Healthy / likely break / uncertain:
- First missing AP:
- Last working AP:
- Affected downstream APs:
- Alert created? yes / no:
- Report data visible? yes / no:
- Technician interpretation:

## Screenshots captured

- [ ] Scanner readiness
- [ ] Test Connection result
- [ ] Scan result summary
- [ ] AP candidate groups
- [ ] AP inventory
- [ ] Chain map
- [ ] Fault-check result
- [ ] Alert
- [ ] Report page

## Issues found

- Scanner/readiness issues:
- Candidate accuracy issues:
- UI/mobile issues:
- Chain/fault-check issues:
- Documentation gaps:
- Real MikroTik compatibility issues:

## Fixes needed

- Must fix before next field trial:
- Should fix soon:
- Nice-to-have:

## Rollback

- Returned to `MIKROTIK_SCANNER_MODE=mock`? yes / no:
- Ran `macho:scanner-check` after rollback? yes / no:
- Notes:
