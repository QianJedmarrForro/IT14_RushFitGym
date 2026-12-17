#!/usr/bin/env bash
# Exercise the real release script without a token, Docker daemon or network.
set -euo pipefail
export RUNNER_TEMP=/tmp RAILWAY_TOKEN=test RAILWAY_SERVICE=test GITHUB_SHA=test

docker() {
  case " $* " in
    *" up --detach --json "*)
      echo "$UPLOAD"
      ;;
    *" deployment list "*)
      printf '[{"id":"previous","status":"SUCCESS"},{"id":"current","status":"%s"}]\n' "$STATUS"
      ;;
    *) return 2 ;;
  esac
}
sleep() { STATUS=SUCCESS; }
export -f docker sleep

check() {
  local expected=$1 actual=0 output
  output=$(STATUS=$2 bash .github/scripts/railway-release.sh 2>&1) || actual=$?
  if [[ "$actual" != "$expected" || "$output" != *"$3"* ]]; then
    echo "Unexpected result for $2 (exit $actual): $output" >&2
    exit 1
  fi
}

export UPLOAD='{"deploymentId":"current"}'
check 0 SUCCESS "Check 1: SUCCESS"
check 1 FAILED "ended with FAILED"
check 1 CRASHED "ended with CRASHED"
check 0 DEPLOYING "Check 2: SUCCESS"
if UPLOAD='{}' STATUS=SUCCESS bash .github/scripts/railway-release.sh; then
  echo 'Accepted an upload with no deployment ID' >&2
  exit 1
fi
