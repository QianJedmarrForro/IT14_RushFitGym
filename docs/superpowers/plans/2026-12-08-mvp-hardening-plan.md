# RushFit Gym MVP Hardening Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Close the Lab Exam 2 MVP gaps while preserving the existing RushFit Gym membership, approval, payment, attendance, and coach workflows.

**Architecture:** Add a thin staff-only import controller/service using native CSV parsing, add reproducible Docker and CI configuration, and document the existing main flow and business rules. Extend the current feature-test style with focused tests for import, access control, validation, and boundary rules.

**Tech Stack:** Laravel 13, PHP 8.5, Blade, SQLite for tests/local development, MySQL 8 in Docker, PHPUnit.

**Spec:** `docs/superpowers/specs/2026-12-08-mvp-hardening-design.md`

## Global Constraints

- Keep the current main flow: member registration, staff approval, payment approval, and QR attendance.
- Do not add PDF, SMS/email delivery, deployment, monitoring, or release automation.
- Bad import rows must be reported with row numbers and reasons; never silently skipped.
- Staff-only pages must return `403` to other authenticated roles, including direct URL access.
- Existing tests and local SQLite behavior must remain working.

## Review Focus

- CSV files with a header-only file, blank required fields, malformed dates, duplicate emails, and valid rows mixed with invalid rows: the response reports each rejected row and still imports valid rows.
- A member or coach requesting the staff import URL: the middleware returns `403` and no import is performed.
- Membership payment approval when the member has a future expiry: the new expiry extends from the current expiry, not from today.
- Attendance scans with an invalid or unapproved member ID: the endpoint returns a clear `422` response without creating a record.
- A CSV upload with an unexpected header or oversized file: the form returns a clear validation error and does not partially import rows.

### Task 1: Add the staff member CSV import

**Files:**
- Create: `app/Services/MemberCsvImporter.php`
- Create: `app/Http/Controllers/Admin/MemberImportController.php`
- Create: `resources/views/admin/member-import.blade.php`
- Modify: `routes/web.php`
- Modify: `resources/views/admin/layout.blade.php`
- Test: `tests/Feature/AdminMemberImportTest.php`

**Interfaces:**
- `MemberCsvImporter::import(UploadedFile $file): array{imported:int, rejected:array<int,array{row:int,reason:string}>}` consumes a validated CSV upload and creates pending member users and membership transactions.
- `MemberImportController::create(): View` renders the upload form; `store(Request $request): RedirectResponse|View` validates and presents the result.

- [ ] Write failing tests for valid-row import, mixed valid/invalid rows, duplicate email rejection, malformed date rejection, invalid headers, and staff-only access.
- [ ] Run `php artisan test --filter=AdminMemberImportTest` and verify the new tests fail because the route/controller/service do not exist.
- [ ] Implement the importer with strict headers, native CSV parsing, row numbers, required-field validation, duplicate checks against the database and within the file, and a transaction per accepted row.
- [ ] Add the staff-only GET/POST routes and Blade result form; preserve accepted rows when other rows are rejected.
- [ ] Run the focused test file and verify it passes.
- [ ] Run `php artisan test` and verify the complete suite passes.

### Task 2: Add Docker startup and CI

**Files:**
- Create: `Dockerfile`
- Create: `docker-compose.yml`
- Create: `docker/entrypoint.sh`
- Create: `.dockerignore`
- Create: `.github/workflows/tests.yml`
- Modify: `.env.example`

**Interfaces:**
- `docker compose up --build` starts the Laravel web service and MySQL service, waits for the database, runs migrations, and serves the application.
- GitHub Actions runs `php artisan test` with an in-memory SQLite database on push and pull request.

- [ ] Add the Docker image, compose services, health check, environment variables, persistent database volume, and entrypoint migration command.
- [ ] Add the CI workflow with PHP 8.5, Composer dependencies, Node asset build, SQLite configuration, and the project test command.
- [ ] Validate YAML syntax and run the local test suite; if Docker is available, run `docker compose config` and a smoke startup.

### Task 3: Add project documentation and sample evidence

**Files:**
- Modify: `README.md`
- Create: `docs/mvp-scope-sheet.md`
- Create: `docs/business-rules.md`
- Create: `docs/sample-members.csv`
- Create: `docs/erd.md`
- Create: `docs/panel-test-cases.md`

**Interfaces:**
- README documents setup, accounts, main flow, routes, tests, import format, and Docker startup.
- Scope Sheet records done, partial, and final-lab items using the guide's template.

- [ ] Document the actual roles, main flow, membership plans, approval rules, attendance rules, import format, and test commands.
- [ ] Add 10-20 clean realistic sample CSV rows matching the importer.
- [ ] Add the scope sheet, business rules, ERD summary, and three panel boundary cases.
- [ ] Verify every command and path in the docs exists in the repository.

### Task 4: Strengthen automated proof of the guide requirements

**Files:**
- Modify: `tests/Feature/AdminInterfaceTest.php`
- Modify: `tests/Feature/MemberTransactionTest.php`
- Modify: `tests/Feature/MemberAttendanceHistoryTest.php`
- Create or modify: `tests/Feature/ExamRequirementTest.php`

**Interfaces:**
- Tests pin the guide's role protection, validation, main-flow transitions, and boundary behavior to observable HTTP/database outcomes.

- [ ] Write failing tests for staff import URL denial, invalid main-flow form input, future membership extension, and invalid attendance scan behavior.
- [ ] Run the focused tests and verify each new assertion fails for the intended missing coverage.
- [ ] Add only the minimal test setup/assertions needed; do not weaken existing behavior.
- [ ] Run the full suite and verify it passes.
