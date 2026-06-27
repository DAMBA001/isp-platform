# Real MikroTik Hardware Testing

This guide prepares MACHO APP for safe real MikroTik testing. It does not require hardware for local development, and mock mode remains the default.

## Safety Promise

MACHO APP real scanner mode is read-only. The scanner must only run:

```text
/system identity print
/system resource print
/interface print terse
/interface bridge print terse
/interface bridge port print terse
/interface bridge host print terse
/ip address print terse
/ip arp print terse
/ip dhcp-server lease print terse
```

Do not add write/configuration commands. Do not change Hotspot, PPPoE, RADIUS, queues, firewall, NAT, IP pools, bridge ports, scripts, schedulers, or billing systems.

## MikroTik User Guidance

Create a dedicated MikroTik user for MACHO APP hardware testing. Do not use an admin or full-write account.

Use the least-privilege read-only permissions available for your RouterOS version and site policy. Confirm the user can SSH into the router and run the approved `print` commands above, but cannot change configuration.

## App Configuration

Set scanner mode to real:

```env
MIKROTIK_SCANNER_MODE=real
PYTHON_BINARY=python
```

On this Laragon machine, run Artisan commands with:

```bash
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe
```

## First-Time Setup

Owners and admins can open `/setup` to follow the safe first-network flow: create a site, add one read-only MikroTik gateway, test its connection, run a scan, field-verify and confirm APs, enter their physical chain order, then run Fault Check. Mock mode supports the same workflow without contacting hardware; real mode remains read-only and should begin with one verified gateway.

## Install Paramiko

Install Paramiko for the same Python executable configured in `PYTHON_BINARY`:

```bash
python -m pip install paramiko
```

Then verify readiness:

```bash
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan macho:scanner-check
```

## Test Flow

1. Open `/scanner-readiness` as an owner or admin.
2. Confirm scanner mode, Python, Paramiko, scanner script, and command guard status.
3. Add a MikroTik gateway in MACHO APP using the read-only MikroTik username.
4. Run Test Connection on the site page.
5. Run Scan for APs on the site page.
6. Open the scan result and confirm gateway health, detected devices, likely APs, and clients are shown.
7. Confirm APs only after reviewing the results.

## Field Trial Validation

Start with one known gateway during a maintenance window. Test Connection must succeed before Scan for APs. For every real-mode scan, compare the reported router identity, interface counts, candidate MAC addresses, and AP location with the physical installation. A likely-AP confidence score is a triage signal only; it does not prove a device is an AP or establish its topology.

Build a chain in physical order from the MikroTik outward: position 1 is the AP physically nearest the gateway, then each actual downstream cable or wireless-backhaul hop. Do not use scan order, a MAC address, DHCP order, or confidence score to infer this path. Fault Check depends on the order being field-verified.

After a trial, record discrepancies, leave uncertain candidates unconfirmed, and return to mock mode when real scanning is no longer needed.

## AP Detection Confidence

MACHO APP uses only the approved read-only bridge host, DHCP lease, ARP, interface, and MAC/OUI data. It groups observations into high-confidence and medium-confidence AP candidates, clients, routers/gateway-like devices, unknown devices, and ignored devices. Each result includes concise reasons such as bridge visibility, AP/CPE-like hostname, networking-equipment vendor hint, or ARP-only management-looking IP.

Confidence is a field-triage aid, not proof of device role or topology. Validate MAC address, management IP, location, and physical installation before confirming an AP. The gateway's own interface MAC is never an AP candidate.

Common false positives include CPEs operating in router mode, networking equipment with an AP-like hostname, and devices with static management IPs. Common false negatives include APs behind NAT or router mode, APs on another VLAN/bridge, hosts missing from the bridge table, and APs whose vendor or hostname provides no useful signal. Router-mode/NAT devices may hide downstream APs entirely.

The scanner cannot determine the physical chain order automatically. Enter chains manually from the MikroTik outward after verifying each cable or wireless-backhaul hop in the field.

## Expected Outputs

Test Connection should show a success message if SSH authentication works.

Scan for APs should create a scan result with:

- gateway health from system/resource/interface output
- detected devices from bridge host, DHCP lease, and ARP output
- likely AP classification where confidence is high
- clear failure messages if the router cannot be reached

## Troubleshooting SSH Errors

- Connection timed out: check router IP, SSH port, VPN/routing, and firewall reachability.
- Connection refused: SSH may be disabled or the port may be wrong.
- Authentication failed: check username/password and confirm the user is allowed to SSH.
- SSH negotiation or KEX error: update Paramiko, check RouterOS SSH algorithm support, and confirm the router allows modern SSH clients.
- Paramiko missing: run `python -m pip install paramiko` for the configured Python.
- Python not found: set `PYTHON_BINARY` to the full path of a working Python executable.
- Python path incorrect on Windows: run the configured `PYTHON_BINARY --version` from the same terminal that runs Artisan.
- No bridge hosts found: confirm the MikroTik has a bridge host table for the network segment being scanned and that the read-only user can run `/interface bridge host print terse`.
- Device reachable but scan empty: check whether APs are behind a different bridge, VLAN, or upstream device, and compare DHCP/ARP/bridge host tables from a read-only terminal session.
- Windows firewall or network reachability: confirm the app server can reach the MikroTik SSH port with the same IP and port entered in MACHO APP.
- Read-only user permission limitations: confirm the read-only user can run all approved `print` commands without being able to change configuration.

MACHO APP does not expose decrypted passwords in views, logs, errors, or command output.

## Return To Mock Mode

When real hardware is unavailable, switch back to:

```env
MIKROTIK_SCANNER_MODE=mock
```

Then clear config cache:

```bash
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan config:clear
```
