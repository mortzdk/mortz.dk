#!/bin/sh
set -eu
date -u +%Y-%m-%dT%H:%M:%SZ > "$(dirname "$0")/../var/last-deployed.txt"
