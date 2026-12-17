# RushFit staging and release checks

Use an isolated checkout and synthetic records. This guide does not authorize a deployment. Keep the production release disabled until the owner documents containment, verifies the release candidate and approves its exact commit.

## 1. Verify the release checkout

Fetch the latest main and work in a clean checkout. Preserve any local work before updating an older checkout. A merge that stops tracking files can remove those files from other checkouts. Keep approved private backups outside the repository.

Run the following with PHP 8.5, Composer 2, Node 22 and Docker available. Run the shell scripts in Bash, including Git Bash on Windows. For a fresh checkout, copy `.env.example` to `.env` and generate a local key with `php artisan key:generate` after installing PHP dependencies. Never overwrite an existing key. Check that PHPUnit is using its in-memory SQLite configuration and no external database environment variables override it.

```sh
git rev-parse HEAD
sh tests/release-artifacts.sh
composer validate --no-check-publish
composer install --no-interaction --prefer-dist
composer audit --locked --no-dev
npm ci
npm audit
npm run build
npm test
php artisan test --compact
docker compose config --quiet
docker build -t rushfit:stage .
sh tests/image-smoke.sh rushfit:stage
node tests/staging-rehearsal.mjs rushfit:stage
```

The artifact guard is provided by PR #24. A missing guard or a failed check blocks the release. Keep the release workflow disabled during local tests.

## 2. Rehearse migration, recovery and rollback

The Node script creates a random Docker network, a new MySQL 8.4 instance with temporary storage and a local web container bound only to loopback. It uses random test credentials and never reads your application environment. It runs migrations in a separate container, checks for an empty account roster before and after startup, and checks health, forwarded HTTPS, login and secure cookies.

The script encrypts a synthetic SQL dump in memory with AES-256-GCM, authenticates it, restores it into a new schema, checks a marker and selected table counts, and opens a new session against the restored database. The ephemeral services stop at the end. No durable backup is created. To also check the last known good image, supply a second **local** image tag.

```sh
node tests/staging-rehearsal.mjs rushfit:stage rushfit:previous
```

A passing login on the prior image demonstrates a limited application rollback. Before releasing, also test the provider's own backup and restore process into a separate restricted database. Record the recovery time, acceptable data loss, responsible operator and previous image digest. Do not run destructive migrations or restore over live data during a drill.

For the exam workflow use a different, fresh Compose project and the demo build target described in the README. The browser test imports records and changes attendance. Run it only from an empty scratch directory with an absolute script path and an explicit loopback `MVP_BASE_URL` for that disposable project.

## 3. Prepare an isolated hosted staging environment after owner approval

1. Use separate service credentials, domain, application key and database. Keep autodeploy off. Use the default production Docker target, never the Compose demo. Do not upload the entire checkout.
2. Set `APP_ENV=production`, `APP_DEBUG=false`, a persistent private `APP_KEY`, the correct HTTPS `APP_URL`, `SESSION_SECURE_COOKIE=true`, `SESSION_DRIVER=database` and `CACHE_STORE=database`. Keep contact data and credentials out of logs. Configure access-controlled monitoring with redaction before accepting users. The image suppresses application logs by default.
3. Configure the MySQL driver with private host, port, database, username and password variables. Keep `DB_URL` unset. Use the tier's trusted CA path in `MYSQL_ATTR_SSL_CA`. Require certificate verification and confirm that an incorrect certificate fails. Verify foreign keys, pessimistic transaction handling and nested savepoints on the exact TiDB tier. A local in-memory TiDB test cannot establish hosted TLS or distributed locking behavior.
4. Restrict ingress to the trusted edge. Keep the web service disconnected from GitHub autodeploy. Verify the production Dockerfile, pre-deploy command `php artisan migrate --force` and health check `/up` with a 120-second timeout in Railway. Check the effective settings even when [railway.json](../railway.json) is present. Keep demo seeding off, leave the start command unset and let Railway assign `PORT`. Confirm that `/login` and a database-backed session work after health is green.
5. With PR #25 present, an authorized operator can run `php artisan rushfit:operator` from a private interactive service terminal **once** for an empty staff roster. Enter the name and use the hidden email and password prompts. Do not put credentials in commands, variables in source control, screenshots or tickets. Independently verify identity before issuing credentials. Replace the temporary password immediately using the staff password screen.
6. For verified staff or coach recovery run `php artisan rushfit:operator --recover` in that private terminal and confirm the account role before revoking sessions. Members use the staff reissue action. Temporary passwords expire after 24 hours, including in existing sessions. Reissue pre-migration temporary credentials with missing deadlines. Normal passwords are unaffected.
7. Check registration, member approval, payment, renewal, expiry, imported-member setup, protected notes and contacts, and two different scanners. With PR #26 a repeated request with the same key replays its result. Separate scans within five seconds are rejected. If a page reload loses the pending key, inspect the latest visit before retrying. Verify the actual camera on the intended HTTPS device.

## 4. Production go/no-go

- The data owner must privately assess any prior exposure, document session and credential response, and decide whether coordinated history cleanup is required. A clean checkout does not erase older versions. Do not set the backup gate based only on a merged cleanup PR.
- Require current green CI for the exact main commit, a tested recovery plan, protected production reviewers and main-only access. Confirm the target project and service. Keep production credentials out of staging.
- After the owner records containment, enable the repository backup flag described in the [README](../README.md#railway-and-tidb-cloud-releases). Each passing push to main automatically requests production approval. Review the exact commit in GitHub Actions, reject superseded requests and approve only the intended release. The workflow checks the active deployment and public pages. Confirm login and database writes before admitting users.
- If verification fails, pause new writes and traffic. Restore the previously tested application image against a compatible schema. If database recovery is necessary, restore into an isolated database first, verify the recovery point and reconcile intervening writes before switching. Preserve evidence and involve the data owner.

See the [Railway pre-deploy guide](https://docs.railway.com/deployments/pre-deploy-command), [TiDB TLS setup](https://docs.pingcap.com/tidbcloud/secure-connections-to-serverless-clusters/) and [GitHub sensitive data guidance](https://docs.github.com/en/authentication/keeping-your-account-and-data-secure/removing-sensitive-data-from-a-repository).
