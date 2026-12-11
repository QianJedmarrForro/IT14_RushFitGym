# RushFit Gym business rules

## Plans and payment
- Plans use exact calendar days: Basic Monthly 30 days / PHP 1,200; Quarterly Standard 90 days / PHP 3,200; Annual VIP 365 days / PHP 10,800.
- Only active plans can be purchased. The submitted transaction snapshots the decimal price and duration; subsequent catalog changes do not change that purchase.
- Application approval and cash-payment confirmation are separate actions. An approved application alone does not activate access.
- Staff confirms collected cash on Payments only after approving the member application.
- A pending payment can be approved or declined once. Approval and membership extension run in one database transaction with row locks.
- Renewal extends from the existing expiry if it is in the future, otherwise from the current time. Expiry is exclusive: access ends exactly at that instant.
- Members may have only one pending renewal at a time.

## Attendance
- A new visit requires an approved member and a future membership expiry produced by payment approval.
- A scan with an open visit closes that visit, even if membership expired during the visit. An expired member cannot begin another visit.
- The camera stops after one decoded QR so keeping a pass in view cannot repeatedly toggle attendance.
- Camera scanning, QR image upload, and manual/USB member-ID entry all use the same staff-only validation endpoint.
- QR generation and decoding are bundled locally. Camera access requires localhost or HTTPS; image/manual input works without a camera.

## Import and account access
- Full registration files use the ordered header in docs/sample-members.csv. Date of birth uses YYYY-MM-DD, phone numbers use 09 plus nine digits, and time uses HH:MM.
- Valid rows import while rejected rows include their row number and reason. Emails are normalized to lowercase and checked for duplicates in the file and database.
- Full registration imports start with pending approval and payment and completed onboarding.
- Six-column rosters use `Name,Email,Member_id,Fitness_goal,Membership_plan,Status`. IDs use RFG- and four digits and must be unique. Status is pending or approved. Approval carries through onboarding and grants no paid access. Onboarding creates the registration payment once.
- Roster goals `endurance` and `general_fitness` map to `endurance_cardio` and `general_wellness`. Flexibility and mobility is stored as `flexibility_mobility`.
- Each imported member receives a unique temporary password shown only in the staff response. Staff privately gives it to the verified member. No email service is required.
- Members must change their temporary password before accessing the portal. Staff can issue replacement credentials from Members after verifying identity; old passwords and database sessions are invalidated.
- Availability must start at or after 07:00, end at or before 21:00, and end after it starts. Days must be valid and distinct.

## Coach workflow
- Self-guided members do not create a coach request.
- Personal/group requests go only to approved coaches. Coaches can approve/decline only their own requests.
- Approval assigns the coach and declines competing pending requests for that member.

## Demo persistence
- Docker starts the app and local MySQL database, migrates automatically, and seeds missing demo accounts.
- Restarting does not overwrite existing demo passwords, approvals, or onboarding progress.
- An automatically generated APP_KEY persists in the storage volume when no explicit key is configured.
