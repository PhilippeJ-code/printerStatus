#!/bin/bash
set -e

PROGRESS_FILE=/tmp/jeedom/printerStatus/dependance
if [ -n "$1" ]; then
    PROGRESS_FILE=$1
fi

cleanup() {
    rm -f "$PROGRESS_FILE"
}
trap cleanup EXIT

mkdir -p "$(dirname "$PROGRESS_FILE")"
touch "$PROGRESS_FILE"
echo 0 > "$PROGRESS_FILE"

echo "********************************************************"
echo "*       Installation des dépendances printerStatus     *"
echo "********************************************************"

export DEBIAN_FRONTEND=noninteractive

echo 20 > "$PROGRESS_FILE"
apt-get update

echo 50 > "$PROGRESS_FILE"
apt-get install -y php-snmp

echo 80 > "$PROGRESS_FILE"
if command -v systemctl >/dev/null 2>&1; then
    systemctl reload apache2 2>/dev/null || true
    for svc in $(systemctl list-units --type=service --state=running --no-legend 'php*-fpm.service' 2>/dev/null | awk '{print $1}'); do
        systemctl reload "$svc" 2>/dev/null || true
    done
fi

echo 100 > "$PROGRESS_FILE"
echo "********************************************************"
echo "*            Installation terminée avec succès         *"
echo "********************************************************"
