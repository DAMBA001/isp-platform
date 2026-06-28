import argparse
import json
import socket
import sys
import time

try:
    import paramiko
except ImportError:
    print(json.dumps({
        "success": False,
        "error": "Paramiko is not installed. Run: pip install paramiko",
        "stage": "import"
    }))
    sys.exit(1)


READ_ONLY_COMMANDS = {
    "resource": "/system resource print",
    "interfaces": "/interface print terse",
    "bridges": "/interface bridge print terse",
    "bridge_ports": "/interface bridge port print terse",
    "bridge_hosts": "/interface bridge host print terse",
    "ip_addresses": "/ip address print terse",
    "arp": "/ip arp print terse",
    "dhcp_leases": "/ip dhcp-server lease print terse",
    "identity": "/system identity print",
}


def run_command(ssh, command, timeout=15):
    stdin, stdout, stderr = ssh.exec_command(command, timeout=timeout)
    output = stdout.read().decode("utf-8", errors="ignore")
    error = stderr.read().decode("utf-8", errors="ignore")
    return output.strip(), error.strip()


def scan_mikrotik(host, port, username, password, mode="full"):
    started = time.time()

    result = {
        "success": False,
        "error": None,
        "stage": "starting",
        "connection": {
            "host": host,
            "port": port,
            "username": username,
        },
        "mode": mode,
        "raw": {},
        "summary": {
            "router_identity": None,
            "resource_read": False,
            "interfaces_read": False,
            "bridges_read": False,
            "bridge_ports_read": False,
            "bridge_hosts_read": False,
            "ip_addresses_read": False,
            "dhcp_leases_read": False,
            "arp_read": False,
        },
        "duration_ms": None,
    }

    try:
        result["stage"] = "tcp_check"

        sock = socket.create_connection((host, port), timeout=8)
        sock.close()

        result["stage"] = "ssh_connect"

        ssh = paramiko.SSHClient()
        ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())

        ssh.connect(
            hostname=host,
            port=port,
            username=username,
            password=password,
            timeout=12,
            banner_timeout=12,
            auth_timeout=12,
            look_for_keys=False,
            allow_agent=False,
        )

        result["stage"] = "read_commands"

        commands = READ_ONLY_COMMANDS if mode == "full" else {
            "identity": READ_ONLY_COMMANDS["identity"],
        }

        for key, command in commands.items():
            output, error = run_command(ssh, command)

            result["raw"][key] = {
                "command": command,
                "output": output,
                "error": error,
            }

            if key == "identity" and output:
                result["summary"]["router_identity"] = output

            if key == "resource" and output:
                result["summary"]["resource_read"] = True

            if key == "interfaces" and output:
                result["summary"]["interfaces_read"] = True

            if key == "bridges" and output:
                result["summary"]["bridges_read"] = True

            if key == "bridge_ports" and output:
                result["summary"]["bridge_ports_read"] = True

            if key == "bridge_hosts" and output:
                result["summary"]["bridge_hosts_read"] = True

            if key == "ip_addresses" and output:
                result["summary"]["ip_addresses_read"] = True

            if key == "dhcp_leases" and output:
                result["summary"]["dhcp_leases_read"] = True

            if key == "arp" and output:
                result["summary"]["arp_read"] = True

        ssh.close()

        result["success"] = True
        result["stage"] = "completed"

    except socket.timeout:
        result["error"] = "TCP connection timed out. Check MikroTik IP, port, network, or VPN."
    except ConnectionRefusedError:
        result["error"] = "Connection refused. SSH may be disabled or wrong port."
    except paramiko.AuthenticationException:
        result["error"] = "Authentication failed. Check MikroTik username/password."
    except paramiko.SSHException as e:
        result["error"] = f"SSH error: {str(e)}"
    except Exception as e:
        result["error"] = f"Unexpected error: {str(e)}"
    finally:
        result["duration_ms"] = int((time.time() - started) * 1000)

    return result


def main():
    parser = argparse.ArgumentParser(description="MACHO APP MikroTik read-only scanner")
    parser.add_argument("--host", required=True)
    parser.add_argument("--port", required=True, type=int)
    parser.add_argument("--username", required=True)
    parser.add_argument("--password-stdin", action="store_true")
    parser.add_argument("--mode", choices=["full", "probe"], default="full")

    args = parser.parse_args()
    password = sys.stdin.read().rstrip("\r\n") if args.password_stdin else None

    if password is None:
        print(json.dumps({
            "success": False,
            "error": "Password must be provided through stdin.",
            "stage": "arguments"
        }))
        sys.exit(1)

    result = scan_mikrotik(
        host=args.host,
        port=args.port,
        username=args.username,
        password=password,
        mode=args.mode,
    )

    print(json.dumps(result))


if __name__ == "__main__":
    main()
