# Submission readiness and external evidence

## Lab Exam 2 tracker — checked 11 December 2026

Checked boxes mean observed evidence exists; unchecked boxes still require acceptance or external work. See verification.md for the limits of the automated rehearsal.

### A. Working MVP
- [x] Main membership-to-attendance flow rehearsed end to end against fresh MySQL on 9 December 2026, with external browser requests blocked.
- [x] Membership activation/renewal and QR attendance validation work beyond CRUD. All 72 PHP tests and both JavaScript tests passed.
- [x] Staff, coach and member login/access control covered by automated tests. In RushFit, staff is the administrative role; members/coaches must be denied staff URLs.
- [x] CSV import accepts valid records and reports bad rows; automated import tests pass.
- [x] Main-flow validation covered by automated tests.
- [ ] Client-approved imported demo records: the supplied 12-member CSV is synthetic, not verified client data.

### B. Plan
- [x] GitHub issues #1–#3 and #8–#11 cover the main flow, recent changes and remaining acceptance checks.
- [x] [Lab 2 board](https://github.com/users/QianJedmarrForro/projects/1/views/2) verified after reload. To do holds #10 and #11, In Progress holds #3, and Done holds #1, #2, #8 and #9.
- [x] Client business rules documented in docs/business-rules.md; client confirmation remains outstanding.

### C. Code
- [x] Shared GitHub repository exists and contains the application.
- [x] [PR #4](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/4) merged into main on 9 December 2026 (16b1c773). Merge proceeded without teammate review; that separate requirement remains incomplete.
- [ ] Teammate feedback on each feature PR. GitHub shows no reviews, inline comments or discussion on PRs #4, #6 and #7.
- [ ] Every member has contributions across several weeks: available history does not establish this for every member.
- [x] README explains purpose, main flow and setup.

### D. Build
- [x] Web-app Dockerfile exists and builds.
- [x] Compose starts app and local MySQL together.
- [x] Fresh isolated database automatically migrates and seeds on startup; repeated locally on 9 December 2026. A second physical clean computer was not used.

### E. Test
- [x] Automated tests cover working membership, attendance and coach workflow logic.
- [x] Edge cases cover exact expiry, repeated payment approval, decimal prices and schedule boundaries.
- [x] GitHub Actions is configured for every push and pull request on main and feature branches.
- [x] [Main CI passed](https://github.com/QianJedmarrForro/IT14_RushFitGym/actions/runs/48765350192) for merge commit `024193a` on 11 December 2026.

## Implemented evidence
- Main flow, roles, robust CSV import, temporary-password access, validation and logic tests.
- Docker app + local database and GitHub Actions push/PR workflow.
- README rules/boundaries, clean 12-row CSV, Scope Sheet PDF with embedded ERD.

## Team-owned evidence still to confirm
- Official team name and approval of the documented changes from the saved November 2026 proposal. The four-member roster is filled from that proposal.
- Actual client confirmation of sample data and business rules.
- At least one genuine teammate review comment on each feature PR.
- Each member's genuine contributions over several weeks. Do not rewrite or manufacture past contributions.
- Submission deadline and successful submission of all five listed items (ERD embedded in Scope Sheet).
- Physical camera demonstration and individual live-change rehearsal.

## Verification record
See [the 9 December verification record](verification.md) for the fresh MySQL and browser rehearsal. On 11 December, local tests passed with 420 PHP assertions and two JavaScript tests. Compose validation passed, the app was running and MySQL was healthy.
