# RushFit Gym review handoff

15 December 2026 (Manila)

## Decision

Hold production. No deployment or live service changes were performed.
GitHub merged PRs #13 through #27. The [merged commit](https://github.com/QianJedmarrForro/IT14_RushFitGym/commit/111ca156239b3ec5d2a79b4a95067cee8bc4c369)
matches the tested 15-PR candidate file for file. No tracked database backup,
ZIP or temporary PNG remains under tmp/ in that commit. Older versions still exist.
The [final main workflow](https://github.com/QianJedmarrForro/IT14_RushFitGym/actions/runs/49492072735) passed all three jobs, including MySQL and the production image rehearsal.
Use the [staging guide](https://github.com/QianJedmarrForro/IT14_RushFitGym/blob/111ca156239b3ec5d2a79b4a95067cee8bc4c369/docs/staging-release.md).
The operator authorized local rehearsals only. Ask before any hosted deployment.
The original working copy remains on local main at the development base below.
Preserve its uncommitted README and five other edits when incorporating upstream
changes. The remote README also changed. Use an isolated checkout for review.

- Repository  https://github.com/QianJedmarrForro/IT14_RushFitGym
- Base        main 024193a27c2bda892dc0017f9f9a56f6bbaaf180
- Author and GitHub push account  besagasandrei-code

Start by checking the latest main, open PR heads and working tree. Keep one branch
per item and verify both Git author and authenticated GitHub account before writes.
Preserve the six pre-existing documentation edits and both local handoffs. Leave
tracked runtime files alone. Never send client records, secrets, backups or contact
data to chat or logs. No live infrastructure access, deployment, merging by the assistant, credential
changes, data deletion or history rewrite has been approved.

## Changes by pull request

PRs #13 through #23 used the original base. PRs #24 through #27 used main at 12ffbc8. The counts below are
SQLite tests and assertions for that branch. Follow the links for files and diffs.

1. [#13](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/13) `c017c3b`  74 / 437  MemberPortalController and member/pass
   QR has the existing member ID payload only. It requires approval, a paid
   transaction, unexpired membership and an ID. Tests cover access states.
2. [#15](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/15) `041d619`  76 / 454  Coaching request migration, action, forms and coach view
   Registration and onboarding show recurring hours and an optional Manila date.
   Tests cover saved and missing preferences, validation and local day boundaries.
3. [#18](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/18) `84b9e9b`  79 / 494  Coach and staff decision controllers and portal views
   A stale decision reports the saved outcome. Schedule approval alerts every
   current linked member once and displays the new hours on the next dashboard
   load. Tests cover both decision orders, superseded requests and role checks.
4. [#16](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/16) `803f20c`  77 / 473  Calendar migration, controller, routes and coach UI
   One editable private note per coach/member/date, up to 5,000 characters.
   Access requires both the current link and an accepted request. Tests cover
   updates, invalid dates, reassignment and denial to other roles.
5. [#14](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/14) `62a2e81`  74 / 488  Linked relationship, controllers, routes and contact views
   Mutual email and mobile visibility requires a current accepted link. No
   Facebook field. Tests exclude unlinked, pending and former relationships.
6. [#19](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/19) `acd170c`  77 / 478  Staff directory controller, routes and admin/contact
   Searches names, email or mobile by POST and paginates 20 per page. Tests
   cover search, pagination, role boundaries and contact data handling.
7. [#17](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/17) `c1f6c69`  74 / 438  Catalog migration, fallback, factory and business rules
   New monthly purchases and renewals cost PHP 500 for 30 days. Pending and paid
   purchase snapshots retain their amounts and durations. Quarterly stays PHP
   3,200 for 90 days. Tests verify display, billing and historical records.
8. [#20](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/20) `f837b6c`  75 / 425 on SQLite and MySQL 8.4
   Docker, Nginx, Laravel DB/proxy settings, README and two workflows. Non-root
   PHP-FPM and Nginx serve public/ on PORT. Startup does not migrate or seed.
   The demo is an explicit local Compose target with loopback ports. Follow the
   new README when preparing a fresh demo or upgrading an old storage volume.
   CI adds MySQL migrations, image checks and an advisory report. Tests cover
   proxy spoofing, SQL binding masking and TLS settings. Two existing tests now
   accept MySQL TIME values with seconds and SQLite values with minutes. Only
   the Composer content hash changed in the lock file. Package versions stayed put.

9. [#21](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/21) `c74d145`  75 / 439  Manila reporting
   Overview and payment totals use the UTC interval between two Manila midnights.
   Approval alerts, admin payments and member receipts use Manila timestamps.
   The rolling 30-day total is unchanged. Exactly expired memberships are no
   longer shown as upcoming expiries. Three new tests passed on both databases.
10. [#22](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/22) `4856f7f`  76 / 495  Authentication limits
    POST login allows 5 submissions per client and normalized email and 30
    per client each minute. Registration allows 10 submissions per client each
    minute. All attempts count, including successful ones. Responses include
    HTTP 429 and Retry-After when limited. Four tests cover recovery, proxy
    headers, isolation and validation. Review these starting limits for shared
    gym networks. Verify trusted edge handling on staging with the
    [Railway header documentation](https://docs.railway.com/networking/public-networking/specs-and-limits).
11. [#23](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/23) `4d8d6ac`  72 / 420  Composer lock updates
    Laravel Framework 13.46.0, Guzzle 8.7.0, Guzzle PSR-7 3.6.1 and Carbon
    3.15.2. Existing version constraints remain unchanged. The updated lock
    cleared the 14 production advisories. Both full and production-only Composer
    and npm audits reported zero known advisories during verification.

12. [#24](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/24) `9b0d17a`  109 / 841  Artifact cleanup
    Removed the approved SQL backup, submission ZIP and three temporary screenshots
    from tracking. Local copies were preserved. A path-only guard now checks test
    and release workflows. The unrelated issue JSON remains tracked.
13. [#25](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/25) `e3d7e96`  114 / 905  Account setup and recovery
    The private interactive command `php artisan rushfit:operator` creates the first
    staff login. Its `--recover` mode covers verified staff and coaches. Staff
    reissue member passwords through the existing UI. Temporary passwords expire
    after 24 hours. Legacy temporary credentials without a deadline need reissue.
    Apply the expiry migration before serving the updated application.
14. [#26](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/26) `629063c`  111 / 862  Attendance retry handling
    A receipts migration and browser keys prevent a lost response from toggling
    the same visit twice. Independent scans have a five-second minimum interval.
    Keys are kept in memory. After a reload, inspect the visit before retrying.
15. [#27](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/27) `2b02573`  109 / 841  Staging and release checks
    The script tests an isolated production runtime and encrypted backup recovery
    in CI. The manual release also checks the latest main and its CI status.

## Latest verification

The combined application passed 116 PHP tests / 926 assertions on each of SQLite,
MySQL 8.4 and local TiDB 8.5.4 using in-memory unistore. The TiDB test instance
used pessimistic transactions with foreign keys and in-place constraint checks on.
The final workflow and documentation change did not change application files.
Three JS tests, Vite, Compose syntax, actionlint, artifact checks and the locked
production dependency audit passed. The new demo passed the browser rehearsal.
Two simultaneous synthetic staff sessions approved one renewal only once, and
a concurrent double scan plus a delayed retry left one open visit and one alert.

A fresh production container ran separate migrations without seeders. Verified
login, forwarded HTTPS, secure HTTP-only session cookies, an AES-256-GCM synthetic
dump restored into a second schema, and session writes from both candidate and
previous images using that schema. No real backup data was touched.
The release archive matched the workflow allowlist (221 entries). The production
image built from that exact archive passed migration, login, cookie and encrypted
restore checks. The operator console command was present.

## Earlier baseline evidence

GitHub push and PR checks passed for all eleven branch heads. Check the latest run after any branch update.
A local combined checkout merged cleanly and passed 109 tests / 841 assertions
on each of SQLite and disposable MySQL 8.4. The baseline was 72 / 420 on SQLite.
Two JS tests, Vite, Compose syntax, Composer validation and workflow lint passed.
Vite reported the optional fontaine fallback warning.

The initial no-cache image build passed. The eleven-PR image also passed its HTTP smoke test. The app root
contained app, artisan, bootstrap, composer.json, config, database/migrations,
public, resources, routes, storage and vendor. No project .env, Git metadata,
tests, docs, SQL, ZIP, tmp, seeders, node_modules or PHPUnit were found. Checked
non-root execution, PHP MySQL support, forwarded HTTPS and /up without a DB.

The combined demo passed the import, password change, separate approvals,
offline QR encode/decode, manual checkout, history and role denial rehearsal.
Run tests/browser/mvp.mjs only from a scratch directory using the absolute
script path and MVP_BASE_URL set to a loopback URL on a fresh disposable demo.

During the first eight-PR rehearsal, a separate Chrome check opened two tabs for both a coaching request and a
schedule update. After approval, the stale decline returned the stored result.
Both linked members received the schedule alert once. The dashboard showed
the new hours. A private calendar note persisted and the staff request returned
403. Recreating the app offline preserved the key and record counts. The first
health probe returned 502 during startup, then /up returned 200 on retry. Use
/up as a readiness check before routing traffic. Test containers were stopped
and their volumes were retained.

## Remaining release gates

1. The data owner has not confirmed containment. Git history still contains the
   old files. Privately assess the affected users and sessions, invalidate exposed
   sessions and rotate any compromised live credentials with explicit approval.
   Decide privately on history remediation. Document the outcome before setting
   P0_BACKUP_RESOLVED. See [GitHub guidance](https://docs.github.com/en/authentication/keeping-your-account-and-data-secure/removing-sensitive-data-from-a-repository).
2. No GitHub environments were configured at the check. A repository admin
   must create the production environment in [Settings → Environments](https://github.com/QianJedmarrForro/IT14_RushFitGym/settings/environments),
   restrict deployments to main, require an independent reviewer, and protect
   the project token and service selection. The collaborator lacks admin rights.
3. Recheck the release SHA if main changes. Obtain separate approval
   before any remote staging or production deployment. Keep autodeploy off.
   No hosted Railway or TiDB service has been accessed. Verify actual TLS, ingress,
   camera, tier-specific constraints, distributed locks, backups, monitoring and
   rollback with redacted logs and isolated synthetic records.
4. Confirm the final approved SHA only after the above checks. Leave dispatch
   disabled until the owner authorizes a specific release. A successful local
   rehearsal does not establish permission or production readiness.
