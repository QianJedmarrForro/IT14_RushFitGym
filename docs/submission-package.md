# Lab Exam 2 submission package

Prepared 9 December 2026. Upload through your instructor's submission link; that destination has not been supplied. The guide requires submission two days before the exam. If submitting late, confirm acceptance with the instructor.

## Submit these five items

| Required item | Ready file or link |
| --- | --- |
| Public GitHub repository | https://github.com/QianJedmarrForro/IT14_RushFitGym |
| GitHub Project board | https://github.com/users/QianJedmarrForro/projects/1 |
| One-page MVP Scope Sheet PDF | [mvp-scope-sheet.pdf](mvp-scope-sheet.pdf) |
| Updated ERD | Embedded in the Scope Sheet; [detailed ERD](erd.md) |
| Clean import sample, 10–20 rows | [sample-members.csv](sample-members.csv), 12 synthetic realistic-format records |

The sample proves the import format, not client provenance. Obtain client confirmation or replace it with an approved anonymized sample before claiming it represents client records. Do not publish private client data to the public repository.

## Verified technical evidence

- 62 PHP tests / 344 assertions and 2 JavaScript tests passed.
- Frontend build, fresh Docker/MySQL startup and browser main-flow rehearsal passed.
- [PR #4](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/4) merged into main (16b1c773); [main CI passed](https://github.com/QianJedmarrForro/IT14_RushFitGym/actions/runs/48221447094) on 9 December 2026.
- [Checklist](submission-checklist.md), [business rules](business-rules.md), [rehearsal](panel-test-cases.md), and [verification details](verification.md).

## Finish before presenting

1. Confirm the working team name and proposal scope changes in the fillable PDF. Roster comes from the saved proposal.
2. Have a genuine teammate leave a meaningful review comment on [PR #4](https://github.com/QianJedmarrForro/IT14_RushFitGym/pull/4). The PR has already merged and main CI passed. The required teammate review was not completed before merge; disclose this gap rather than presenting a later comment as a pre-merge review.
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
