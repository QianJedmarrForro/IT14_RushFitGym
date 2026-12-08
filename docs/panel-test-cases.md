# RushFit Gym Lab Exam 2 rehearsal

## Preparation
1. Run `docker compose up --build -d` while online. Open http://localhost:8000.
2. Verify the login page, member CSV import and scanner; run `php artisan test` and `npm test` locally.
3. Keep Docker images and named volumes on the exam laptop. Test `docker compose up --no-build --pull never -d` with internet disconnected. A first-ever build needs internet to download dependencies.
4. For transfer to another offline computer: `docker save rushfit-gym:local mysql:8.4 -o rushfit-images.tar`, transfer the archive and repository, then `docker load -i rushfit-images.tar` and the offline compose command. Do not commit the image archive.
5. Submit the public repository link, Project board link, one-page Scope Sheet PDF with ERD, and docs/sample-members.csv two days before the exam.

## Thirty-minute rehearsal
- 3 min: start containers, show automatic migrations and login.
- 7 min: staff imports the sample; privately give an imported member its temporary password. Member logs in, changes password, views pending status. Staff approves application, then confirms cash on Payments. Member opens/downloads QR. Staff scans or uploads it to check in/out. Member checks attendance history. Log in as coach and show role isolation too.
- 5 min: import mixed good/bad CSV rows and show rejection reasons; run one README boundary input.
- 5 min: show Issues, board, reviewed merged PR, automated tests and latest successful main-branch CI.
- 10 min: every teammate makes a small real change, runs the relevant test, pushes their feature branch and explains the result.

## Panel inputs
| Input | Expected result |
| --- | --- |
| Availability 07:00-07:01 | Accepted |
| Availability 20:59-21:00 | Accepted |
| Availability 21:00-21:01, or equal start/end | Rejected |
| Exact expiry instant, no open visit | Check-in rejected; no attendance created |
| One second before expiry | Check-in allowed; checkout still allowed after expiry |
| Seven-day plan paid Jan 31 at 08:00 | Expires Feb 7 at 08:00 |
| Price PHP 350.50 | Transaction retains PHP 350.50 |
| Approve the same payment again | Validation error; expiry unchanged |
| Approved application without payment | No active QR; check-in rejected |
| Unknown or pending member QR | Rejected |
| Member/coach opens /admin/members/import | HTTP 403 |

## Messy file
Copy sample-members.csv and add a missing full name, an invalid date, and a duplicate email alongside a new valid row. The valid row imports; each invalid row is reported. Importing the same clean sample twice rejects existing emails; this is expected, not a crash. Use a fresh demo database or different emails when repeating the initial clean import.

## Individual live changes
Practice a plan-price change, a required form field, a report/table column, and role-limited navigation. Tests should prove the business outcome. Prices for future purchases are stored in membership_plans; historical transactions deliberately retain their original price and duration. Do not edit applied migrations as a live price-change mechanism.
