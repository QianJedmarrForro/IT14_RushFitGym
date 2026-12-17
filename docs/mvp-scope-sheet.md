# RushFit Gym MVP scope sheet

IT14/L · Lab Exam 2 · 11 December 2026

**System** RushFit Gym Member and Attendance Portal

**Client** RushFit Gym

**Team** RushFit Gym project team (working name)

**Members** Fritz Andrei E. Besagas, Qian Jedmarr G. Forro, Jose Joenard L. Loja and Shawn Harry D. Yuson

## 1. Main flow

1. Staff import a member CSV, review numbered errors and privately issue temporary passwords.
2. Members change their password at first login. Members on the short roster also complete their profile.
3. Staff approve any pending application, then confirm cash separately to activate the purchased plan.
4. Staff scan the QR pass or enter the member ID at entry and exit. Members can review their visits.

## 2. Feature status

| Feature | Status | What the team can demonstrate |
| --- | --- | --- |
| Main flow | Done | An imported member can pay, enter, check out and view the visit. |
| 1. Membership expiry | Done | Renewals add the purchased days to a future expiry or start now. |
| 2. Payment approval | Done | Approval alone grants no access. Staff can confirm a payment only once. |
| 3. QR attendance | Done | At expiry, new visits are blocked. An open visit can still be closed. |
| Login and roles | Done | Staff, coaches and members can only open pages allowed for their role. |
| CSV import | Done | Six-column rosters and 14-column forms keep valid rows and flag errors. |
| Form validation | Done | Required fields, unique emails and gym hours (07:00 to 21:00) are checked. |
| Docker and MySQL | Done | Compose starts both services and runs migrations before serving the app. |
| Automated tests and CI | Done | 72 PHP and 2 JavaScript tests passed. Main CI passed on commit 024193a. |
| Client data and sign-off | Partial | The 12-row sample is synthetic. Client confirmation is pending. |

## 3. Left for the Final

Rotating QR passes, coach email inquiries, report exports, online deployment and monitoring.

## 4. Changes from the proposal

A static member ID with a live expiry check lets staff validate passes locally. Staff confirm cash in the portal so the team can demonstrate payment without an external payment provider.

Team and client confirmation of these changes is pending.

## 5. Updated ERD

The [one-page PDF](mvp-scope-sheet.pdf) shows the seven domain tables. See the [schema notes](erd.md) for field details. The plan slug is a logical reference. Each transaction stores the price and duration at purchase.

## Lab 2 evidence

- [Kanban board](https://github.com/users/QianJedmarrForro/projects/1/views/2) and [main CI](https://github.com/QianJedmarrForro/IT14_RushFitGym/actions/runs/48765350192)
- [Roster import and retries](https://github.com/QianJedmarrForro/IT14_RushFitGym/issues/8) and [staff attendance](https://github.com/QianJedmarrForro/IT14_RushFitGym/issues/9)
- [Client confirmation](https://github.com/QianJedmarrForro/IT14_RushFitGym/issues/10) and [panel rehearsal](https://github.com/QianJedmarrForro/IT14_RushFitGym/issues/11) remain open. Teammate review evidence is missing for PRs #4, #6 and #7.
