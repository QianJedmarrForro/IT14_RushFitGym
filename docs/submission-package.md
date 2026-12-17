# Lab Exam 2 submission package

Updated 11 December 2026. Upload through your instructor's submission link; that destination has not been supplied. The guide requires submission two days before the exam. If submitting late, confirm acceptance with the instructor.

## Submit these five items

| Required item | Ready file or link |
| --- | --- |
| Public GitHub repository | https://github.com/QianJedmarrForro/IT14_RushFitGym |
| GitHub Project board | https://github.com/users/QianJedmarrForro/projects/1/views/2 |
| One-page MVP Scope Sheet PDF | [mvp-scope-sheet.pdf](mvp-scope-sheet.pdf) |
| Updated ERD | Embedded in the Scope Sheet; [detailed ERD](erd.md) |
| Clean import sample, 10–20 rows | [sample-members.csv](sample-members.csv), 12 synthetic realistic-format records |

The sample proves the import format, not client provenance. Obtain client confirmation or replace it with an approved anonymized sample before claiming it represents client records. Do not publish private client data to the public repository.

## Verified technical evidence

- 72 PHP tests / 420 assertions and 2 JavaScript tests passed.
- The 9 December rehearsal covered a fresh Docker/MySQL startup and the browser flow. On 11 December, Compose validation passed and both services were running.
- [Main CI passed](https://github.com/QianJedmarrForro/IT14_RushFitGym/actions/runs/48765350192) for commit `024193a` on 11 December 2026, including the frontend build, PHP and JavaScript tests and Compose validation.
- [Checklist](submission-checklist.md), [business rules](business-rules.md), [rehearsal](panel-test-cases.md), and [verification details](verification.md).

## Finish before presenting

1. Confirm the working team name and proposal scope changes in the fillable PDF. Roster comes from the saved proposal.
2. PRs #4, #6 and #7 merged without review comments. Disclose that gap and have a teammate review each new feature PR before merging.
3. Confirm each member's genuine contribution evidence. Do not fabricate historical commits.
4. Confirm client-approved demo data and practise messy CSV rejection plus the three README boundary inputs.
5. Every member practises a small code change, test, push, CI check and explanation.
6. Rehearse on the actual exam laptop with prepared Docker images; test camera hardware if demonstrating camera scanning. Image upload/manual scanning are available alternatives.

## Thirty-minute presentation

| Minutes | Demonstration |
| --- | --- |
| 0–3 | Start app/database with Docker; show tables ready and login. |
| 3–10 | Import, member login/password change, staff approval, cash confirmation, QR attendance/history; show roles. |
| 10–15 | Instructor's messy CSV and selected boundary case. |
| 15–20 | Issues/board, reviewed merged PR, tests and green main CI. |
| 20–30 | Each member makes and explains the assigned live change. |

Charts, rotating QR, email/SMS, cloud deployment and UI polish can wait for the Final. Branch protection is useful but not a separate item in the supplied checklist.
