# RushFit Gym

RushFit Gym is a Laravel MVP for managing gym membership applications, staff approvals, cash membership payments, coach requests, coach availability, and QR-based attendance.

## Main MVP flow

1. A member creates an account or staff imports member records from CSV.
2. Imported members change their temporary password at first login. Members imported from a six-column roster then complete onboarding.
3. Staff reviews the application and approves the member.
4. Staff approves the pending membership transaction, which activates or extends the membership.
5. Staff scans the member QR pass to check the member in or out.
6. The member sees membership status and attendance history in the member portal.

Supporting logic includes coach assignment requests, coach approval/decline, coach schedule approval, duplicate pending renewal prevention, and role-level access control.

## Roles

- Staff: member approval, payment approval, plans, coach approval, attendance scanning, and CSV import.
- Coach: assigned-member view, member requests, and availability submissions.
- Member: registration, onboarding, membership transactions, coach requests, profile, and attendance history.

Every staff, coach, and member route is protected by authentication and role middleware. A user who types a URL for another role receives `403 Forbidden`.

## Local setup

Requirements: PHP 8.5+, Composer, Node.js 22+, and npm.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Open <http://localhost:8000>. Demo accounts are seeded by `php artisan db:seed`.

| Role | Email | Password |
| --- | --- | --- |
| Staff | `admin@rushgym.test` | `RushAdmin123!` |
| Coach | `coach@rushgym.test` | `RushCoach123!` |
| Member | `member@rushgym.test` | `RushMember123!` |

## Docker setup

Compose uses MySQL 8.4 and the local `demo` image target. Starting the web process never migrates or seeds. To prepare a **new local exam database** with demo accounts, run the explicit setup step once after building.

```powershell
docker compose build app
docker compose run --rm app php artisan migrate --seed
docker compose up -d
```

When upgrading an older **local demo** storage volume, back it up first. If the old image left files owned by root or another UID, run `docker compose run --rm --no-deps --user root app chown -R www-data:www-data /var/www/html/storage` once to preserve access to the existing key and uploads. Never regenerate the key for an existing installation.

For an existing database use `docker compose run --rm app php artisan migrate` when migrations are due. Compose waits for a healthy database. A generated local key persists in the storage volume when `APP_KEY` is unset. Open <http://localhost:8000>. Stop the services with `docker compose down`.

Prepare images while online. For an initialized offline exam instance run `docker compose up --no-build --pull never -d`. A fresh offline database still needs the explicit setup step. See [offline transfer and rehearsal](docs/panel-test-cases.md). Use `RUSHFIT_PORT` and `RUSHFIT_DB_PORT` to avoid port conflicts. Never use `down -v` on a database whose records you need.

## Railway and TiDB Cloud releases

After a push to `main` passes **Tests**, GitHub queues [Railway production release](.github/workflows/deploy.yml) for approval. Feature branches and pull requests only run CI. Keep Railway’s separate GitHub autodeploy disabled to prevent duplicate deployments and bypassing review.

1. Keep `P0_BACKUP_RESOLVED=true` in repository variables only while the owner confirms containment. Keep required reviewers and main-only access on the `production` environment. Store the Railway project token there as the `RAILWAY_TOKEN` secret and the service name as the `RAILWAY_SERVICE` variable.
2. In **Actions → Railway production release → Review deployments**, check the commit and approve **production**. Reject an obsolete request if a newer merge is waiting. No SHA input or per-release variable is needed.
3. GitHub checks for tracked runtime artifacts, validates the Composer lock, audits production dependencies and rechecks the tested commit against current main. It sends only Docker build inputs, waits for the exact Railway deployment and checks `/up` and `/login` on the public domain. Update the URL in the workflow if the domain changes.
4. If the job fails after upload, inspect Railway before retrying. A failed check does not roll back the app. To retry the latest passing commit, use **Run workflow** on `main` and review the request again.

- Build the default Dockerfile target. Nginx serves `public/` on the injected `PORT` and passes only `index.php` to loopback PHP-FPM. Both run as `www-data`. The production image omits demo seeders. Use `/up` for the health check.
- Set `APP_ENV=production`, `APP_DEBUG=false`, a stable secret `APP_KEY`, the public HTTPS `APP_URL` and `SESSION_SECURE_COOKIE=true`. Allow ingress only through [Railway's edge](https://docs.railway.com/networking/public-networking/specs-and-limits). When Railway injects `RAILWAY_ENVIRONMENT_ID`, Laravel trusts forwarded host and protocol from the immediate peer. Keep request and query logs free of contact details and credentials.
- Use `DB_CONNECTION=mysql` and supply `DB_HOST` (certificate hostname), `DB_PORT` (usually 4000), `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` as private service variables. Leave `DB_URL` unset. For [TiDB Cloud Starter or Essential](https://docs.pingcap.com/tidbcloud/secure-connections-to-serverless-clusters/) set `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt` to enable TLS with server verification. Validate the CA for the actual tier before release.
- Verify [Pre-Deploy Command](https://docs.railway.com/deployments/pre-deploy-command) is `php artisan migrate --force` and the health check path is `/up` in Railway’s deployment details. Configure the service in the dashboard if the values in [railway.json](railway.json) are absent. Keep the start command unset. Use backward-compatible migrations while the previous version serves traffic.
- Run `bash tests/railway-release.sh` with jq installed to check the deployment monitor offline. Do not upload your local checkout or production secrets.

### Database compatibility checks

CI runs migrations and the suite on disposable MySQL 8.4 alongside SQLite, then independently builds and checks the production image. MySQL returns `TIME` with seconds where SQLite preserves the submitted minutes. Test assertions allow both exact representations. Rehearse the target TiDB version separately before release.

- Registration and onboarding wrap `CreateCoachAssignmentRequest::handle` in outer transactions. Laravel uses savepoints here. The schedule decisions reviewed at baseline each have their own transaction. Check for nesting when changing them. [TiDB supports savepoints since 6.2](https://docs.pingcap.com/tidb/stable/sql-statement-savepoint/). Pessimistic transactions require `tidb_constraint_check_in_place_pessimistic` enabled and retain locks after rollback to a savepoint. Verify the target lock mode and concurrent decisions.
- The baseline migrations contain no stored procedures, triggers, temporary tables or FULLTEXT/SPATIAL indexes. Verify [foreign keys](https://docs.pingcap.com/tidb/stable/foreign-key/) (GA in TiDB 8.5), including user self-references, and rehearse the multi-column user changes and rollbacks against [TiDB ALTER TABLE limitations](https://docs.pingcap.com/tidbcloud/sql-statement-alter-table/).

## CSV import

Staff can open **Import members** in the administration sidebar or visit `/admin/members/import`. Download or copy [`docs/sample-members.csv`](docs/sample-members.csv) as the clean sample.

The sample's 14-column format creates a pending member with completed onboarding and a pending registration payment. The six-column roster format accepts the header `Name,Email,Member_id,Fitness_goal,Membership_plan,Status`. It preserves the four-digit RFG member ID and application status. Roster members complete missing profile details during onboarding, which creates their pending registration payment. Neither format confirms cash or activates gym access.

The result shows imported and rejected counts, with a record number and reason for each rejection. Correct the rejected records and retry. Previously accepted emails and roster IDs are reported as duplicates.

After importing, staff privately gives each member the unique temporary password shown in the result. It must be changed before using the portal. Lost credentials can be replaced through **Members → Issue login password** after identity verification. That action invalidates the old password and sessions.

## Membership and attendance rules

Application approval does not confirm payment. Staff confirms collected cash on **Payments**. Each purchase snapshots its decimal price and exact duration in days. Renewals extend from a future expiry, otherwise from now. A payment cannot be processed twice.

Only approved members with a future expiry can start a visit. Expiry is an exclusive instant; an existing visit can still be checked out after expiry. **Scan attendance** supports camera scanning, QR image upload and manual/USB-scanner input. Camera scanning requires localhost or HTTPS; image/manual input is the fallback. QR generation and decoding are bundled locally.

## Three panel boundary inputs

| Input | Expected result | Automated evidence |
| --- | --- | --- |
| Availability `07:00–07:01` or `20:59–21:00` | Accepted; outside gym hours or equal start/end is rejected | `MvpMembershipRulesTest` / `MemberAvailabilityNotificationTest` |
| Scan exactly at membership expiry, with no open visit | Rejected; one second before expiry succeeds; an existing visit can check out afterward | `MvpMembershipRulesTest` |
| Seven-day plan priced PHP 350.50 paid Jan 31, 2026 at 08:00 UTC | PHP 350.50 retained; expiry Feb 7 at 08:00 UTC; approving twice cannot extend it again | `MvpMembershipRulesTest` |

## Tests and CI

Run the full suite with:

```powershell
php artisan test
npm test
npm run build
```

If PHPUnit reports `Cannot open bootstrap script ... vendor/autoload.php` on Windows, first check whether the file exists. In a restricted agent sandbox, PHP can find the file while `is_readable()` returns false. Run the same test command in your normal PowerShell terminal (or an approved execution outside the agent sandbox). On 9 December 2026 this resolved the startup failure and all 62 tests passed. Do not change filesystem permissions or reinstall dependencies solely for this sandbox symptom. If the file is actually missing, run `composer install`.

GitHub Actions runs PHP and QR JavaScript tests on every push and pull request, builds frontend assets, and validates Docker configuration. Check the actual Actions result before declaring CI green.

For a repeatable Chrome browser rehearsal, start a **disposable**, seeded Docker instance on port 8014, then run `node tests/browser/mvp.mjs`. Set `MVP_BASE_URL` for another disposable instance and `PLAYWRIGHT_CHANNEL` if Chrome is unavailable. This imports 12 synthetic members per run and blocks requests to external origins to verify offline operation. It does not prove physical camera hardware works; rehearse that on the exam laptop.

## Project evidence

- [Business rules](docs/business-rules.md)
- [MVP scope sheet](docs/mvp-scope-sheet.md)
- [One-page fillable Scope Sheet PDF with ERD](docs/mvp-scope-sheet.pdf)
- [Submission readiness checklist](docs/submission-checklist.md)
- [Panel test cases](docs/panel-test-cases.md)
- [ERD summary](docs/erd.md)
- [Clean sample import file](docs/sample-members.csv)
- [Lab guide comparison design](docs/superpowers/specs/2026-12-08-mvp-hardening-design.md)

## Current GitHub work

- [Imported-member access story](https://github.com/QianJedmarrForro/IT14_RushFitGym/issues/1)
- [Membership and attendance story](https://github.com/QianJedmarrForro/IT14_RushFitGym/issues/2)
- [Build, test and evidence story](https://github.com/QianJedmarrForro/IT14_RushFitGym/issues/3)
- [Roster imports and retries](https://github.com/QianJedmarrForro/IT14_RushFitGym/issues/8)
- [Staff attendance and open visits](https://github.com/QianJedmarrForro/IT14_RushFitGym/issues/9)
- [Demo roster and rule confirmation](https://github.com/QianJedmarrForro/IT14_RushFitGym/issues/10)
- [Panel and live-change rehearsal](https://github.com/QianJedmarrForro/IT14_RushFitGym/issues/11)
- [Verification record](docs/verification.md)

The saved November 2026 proposal calls for rotating time-sensitive QR codes and coach/member email inquiries. This MVP uses static member-ID QR with live subscription checks; those additional features are explicitly deferred in the Scope Sheet for team/client confirmation.

## Lab Exam 2 submission
- [Submission package and final steps](docs/submission-package.md)
- [Project board](https://github.com/users/QianJedmarrForro/projects/1/views/2)
