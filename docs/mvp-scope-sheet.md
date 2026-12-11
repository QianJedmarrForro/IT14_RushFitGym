# RushFit Gym MVP Scope Sheet

System/client: RushFit Gym Member and Attendance Portal / RushFit Gym.
Team working label: RushFit Gym project team. Members from the saved November 2026 proposal: Fritz Andrei E. Besagas, Qian Jedmarr G. Forro, Jose Joenard L. Loja, and Shawn Harry D. Yuson. Confirm the official team label before submission.

## Main flow
1. Staff imports client-format CSV; member receives a temporary password privately and changes it at login.
2. Staff approves the application, then separately confirms collected cash on Payments.
3. Paid membership activates for the exact purchased duration. Member opens the locally generated QR pass.
4. Staff scans camera/image QR or enters the member ID to check in/out; member views attendance history.

## Feature status
| Feature | Status | Evidence/qualification |
| --- | --- | --- |
| Main flow | Done | PHP end-to-end test; MySQL/browser rehearsal recorded separately |
| Logic 1: payment and expiry | Done | Decimal price/day snapshot, renewal extension, single processing |
| Logic 2: approval workflow | Done | Separate application/payment approval, stale-decision protection |
| Logic 3: attendance | Done | Real local QR decode, expiry validation, check-in/out |
| Roles | Done | Staff/coach/member server-side protection |
| CSV import | Done | Valid rows preserved, numbered rejection reasons, temporary credentials |
| Form validation | Done | Required formats and availability boundaries |
| Docker | Done | App/MySQL, automatic migrations, persistent data/key |
| Tests and CI | Done | 62 PHP tests / 344 assertions and 2 JS tests pass; PR #4 merged; main CI run 48221447094 passed |

## Left for the Final
Rotating time-sensitive QR codes, report PDFs/exports, coach-member email inquiries/SMS, richer dashboards, deployment, monitoring, tagged releases and production hardening.

## Changes from proposal
Compared with the saved November 2026 proposal, this MVP uses static member-ID QR codes with live database expiry validation rather than rotating time-sensitive codes. It supports cash confirmation rather than a broader external-proof workflow, and defers email inquiries and richer reports. These changes focus the exam on a tested membership-to-attendance flow. Team/client approval of these scope changes remains to be confirmed.

## ERD
Embedded in the one-page PDF; detailed version in erd.md. Domain tables: users, membership_plans, membership_transactions, attendances, coach_assignment_requests, coach_schedule_update_requests and notifications.

## Merge and acceptance evidence
PR #4 merged on 9 December 2026 (16b1c773). Main CI: https://github.com/QianJedmarrForro/IT14_RushFitGym/actions/runs/48221447094. Merge proceeded without teammate review; that checklist item remains incomplete.
