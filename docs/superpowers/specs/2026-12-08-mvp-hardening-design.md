# RushFit Gym MVP Hardening

## Intent

Bring the existing RushFit Gym Laravel application into practical alignment with the Lab Exam 2 MVP guide without replacing its current product flow.

## Main flow

1. A member registers with realistic profile, availability, coach preference, and membership-plan data.
2. Staff reviews and approves the member application.
3. Staff approves the member's cash membership transaction and the system activates or extends the membership.
4. Staff scans the member QR pass to check the member in or out, while the member can view the resulting attendance history.

The coach-assignment and coach-availability workflows remain supporting logic features.

## Goals

- Add a staff-only CSV import for member records with per-row success and error reporting.
- Add Docker files that start the web application and database with tables ready after startup.
- Add GitHub Actions test automation.
- Replace the stock README with project-specific setup, flow, business rules, test, import, and demo instructions.
- Add a clean 10-20 row import sample and a one-page MVP scope document in `docs/`.
- Add tests for import failures, role URL protection, validation, membership extension, and attendance boundary behavior.

## Non-goals

- No PDF generation, SMS/email delivery, cloud deployment, monitoring, release tagging, or redesign of the existing UI.
- No replacement of SQLite as the local default; Docker will provide a MySQL service for a clean-machine demonstration while the normal local test suite continues to use SQLite.

## Approaches

1. Documentation-only update: rejected because the guide explicitly tests Docker startup, messy-file import, and CI.
2. Product-flow redesign: rejected because registration, approval, payment, attendance, and roles already form a viable main flow.
3. MVP hardening around the existing flow: selected because it closes the guide gaps with the smallest risk and preserves working behavior.

## Design decisions

- Import is implemented with PHP's native CSV parser, avoiding a new package and making the feature runnable in a clean exam environment.
- Imported member rows use the existing member registration fields and create pending members plus pending membership transactions; duplicate email/member ID rows are rejected and reported.
- The import response is a normal Blade page so staff can see imported and rejected rows immediately.
- Docker uses PHP's built-in server and a MySQL 8 service. The container entrypoint runs migrations before serving the app.
- CI runs the existing Laravel test suite on pushes and pull requests using SQLite in-memory storage.

## Success criteria

- `docker compose up --build` starts the app and database without manual schema work.
- Staff can upload a CSV, see accepted rows and exact rejected-row reasons, and the request does not crash on malformed input.
- A clean sample import file is available for the instructor's messy-file test.
- `php artisan test` passes, and the CI workflow invokes the same test command.
- README and scope documents allow a teammate to run and demonstrate the main flow.
