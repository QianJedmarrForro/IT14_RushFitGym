# Current application ERD

```mermaid
erDiagram
    users ||--o{ membership_transactions : purchases
    users o|--o{ membership_transactions : processes
    membership_plans ||--o{ membership_transactions : "slug (logical)"
    users ||--o{ attendances : attends
    users o|--o{ attendances : scans
    users ||--o{ coach_assignment_requests : "member / coach"
    users ||--o{ coach_schedule_update_requests : submits
    users o|--o{ users : "coach / approver"
    users ||--o{ notifications : "polymorphic recipient"
    users {
        bigint id PK
        string email UK
        string role
        string approval_status
        datetime membership_ends_at
        boolean must_change_password
    }
    membership_transactions {
        bigint id PK
        bigint user_id FK
        string membership_plan
        decimal amount
        int duration_days
        string status
        bigint processed_by FK
    }
    membership_plans {
        bigint id PK
        string slug UK
        decimal price
        int duration_days
        boolean is_active
    }
    attendances {
        bigint id PK
        bigint user_id FK
        datetime checked_in_at
        datetime checked_out_at
        bigint checked_in_by FK
        bigint checked_out_by FK
    }
```

Plan slugs are logical references, not enforced plan foreign keys. Price and duration are copied to each purchase so later catalog changes cannot alter it. Coach request and schedule tables retain their status/decision history. Framework sessions, cache and jobs are omitted from the domain diagram.
