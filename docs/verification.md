# MVP gap-fix verification - 9 December 2026

## Current merge result
PR #4 merged as 16b1c7739ec476faa65ffcb4414d7df32293b53f. Main CI run 48221447094 completed successfully: https://github.com/QianJedmarrForro/IT14_RushFitGym/actions/runs/48221447094. The user requested proceeding without teammate review; review evidence remains incomplete. Earlier entries below describe historical checks and blockers, not the current merge status.

## Checklist follow-up verification — 9 December 2026

- Reproduced PHPUnit startup failure inside the restricted Windows agent sandbox. `file_exists('vendor/autoload.php')` was true while `is_readable(...)` was false. Outside the sandbox readability was true, the autoloader loaded, and `php artisan test` passed: 62 tests, 344 assertions. No application or vendor patch was needed; use a normal terminal or approved unsandboxed test execution.
- Fresh `npm test`: 2/2 passed. Fresh `npm run build`: passed (optional fontaine warning only).
- `docker compose config --quiet`: passed. Built and started a fresh isolated Compose project `rushfit-checklist-1209` with new MySQL/storage volumes on ports 8014/3314. Automatic migration/seeding and HTTP server startup completed. Existing port-8000 containers were left running.
- Live GitHub API confirmed Issues #1–#3, draft/unmerged PR #4 and no submitted PR reviews. Main-branch Actions query returned zero runs.
- Project API remains blocked by missing `project`/`read:project` scope. The available in-app browser is signed out of GitHub. Board creation requires authorized access.
- Team/client acceptance cannot be inferred from synthetic sample data or manufactured review/contribution history.
- Fresh browser rehearsal against the isolated MySQL instance passed: imported-member password change, separate application/payment approvals, offline QR generation and image decoding, manual checkout, history and role denial. An initial attempt ran before database initialization completed and returned an empty response; rerunning after the server reported ready passed.

- PHP: 62 tests passed, 344 assertions (`php artisan test`).
- JavaScript: 2 tests passed (`npm test`): real QR encode/decode and attendance request/error contract.
- Production frontend build passed (`npm run build`). Optional fontaine optimization warning does not prevent the build.
- Independent source review completed; important findings addressed in plan display, active counts, stale decisions, session invalidation, atomic application writes and serialized renewals.
- Fresh Docker build with MySQL succeeded after correcting readiness to use a TCP SQL query. Migrations and seeding ran automatically.
- Isolated Docker instance: port 8014, database port 3314, compose project rushfit-exam-check. Existing application containers/volumes were not changed.
- Browser test (`node tests/browser/mvp.mjs`) passed against MySQL with external origins blocked: CSV import, temporary-password change, separate approvals, QR canvas generation, QR image decode, manual checkout, history and role denial.
- Prepared-image startup used `--no-build --pull never`. Restart preserved generated APP_KEY and user/attendance counts; login returned HTTP 200.
- PDF is one page, rendered and visually inspected; team label and scope approval remain fillable. Roster taken from the saved November 2026 proposal.

## Remaining external acceptance
- GitHub Projects token lacks project scope; native browser connection failed. Board creation remains outstanding.
- User stories are GitHub Issues #1, #2 and #3, created during this audit rather than presented as historical evidence.
- Draft PR and branch CI must be verified after push. A teammate must provide a genuine review before merging; main CI can only be verified after merge.
- Physical camera access was not exercised by the automated image-upload test; rehearse on the exam laptop.
- Confirm the documented proposal changes, official team label, client data and submission deadline. Rotating time-sensitive QR and email inquiries remain Final scope.

## Published review evidence
- Draft PR: https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/4
- Verified commit: 993adc6079416c403df3346ebdef22e4c946cdb2
- Feature-branch CI passed: https://github.com/QianJedmarrForro/IT14_RushFitGym/actions/runs/48182121356
- Pull-request CI passed: https://github.com/QianJedmarrForro/IT14_RushFitGym/actions/runs/48182131414
- Initial CI lacked a generated application key; workflow preparation was corrected and both latest runs passed.
- This is branch/PR evidence; main remains unchanged pending real teammate review and merge.
