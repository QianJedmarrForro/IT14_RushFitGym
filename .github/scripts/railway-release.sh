#!/usr/bin/env bash
set -euo pipefail

: "${RAILWAY_TOKEN:?Missing protected project token}" "${RAILWAY_SERVICE:?Missing service}"

railway() {
  docker run --rm --entrypoint railway -e RAILWAY_TOKEN \
    -v "$RUNNER_TEMP/release:/app:ro" -w /app ghcr.io/railwayapp/cli:latest "$@"
}

# Upload exactly once. Only this deployment can satisfy the production check.
id=$(railway up --detach --json --service "$RAILWAY_SERVICE" --message "GitHub $GITHUB_SHA" |
  jq -er '.deploymentId | strings | select(length > 0)')
echo "Railway deployment $id"

for attempt in {1..90}; do
  status=$(railway deployment list --service "$RAILWAY_SERVICE" --json |
    jq -er --arg id "$id" 'map(select(.id == $id))[0].status // "PENDING"')
  echo "Check $attempt: $status"
  case "$status" in
    SUCCESS) exit 0 ;;
    FAILED|CRASHED|REMOVED|SKIPPED|CANCELLED|CANCELED)
      echo "::error::Railway deployment $id ended with $status"
      exit 1 ;;
  esac
  sleep 10
done

echo "::error::Timed out waiting for Railway deployment $id. Check its status before retrying."
exit 1
