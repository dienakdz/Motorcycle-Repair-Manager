# 14 — Conventions (code + database + API)

## Code style
- PSR-12 formatting
- Laravel conventions:
  - Controllers: `SomethingController`
  - Services: `SomethingService`
  - FormRequests for validation
  - API Resources for responses
- Use strict typing where possible (PHP 8+): `declare(strict_types=1);`

## Naming
- Tables: snake_case plural (`work_orders`, `work_order_lines`)
- Columns: snake_case (`created_at`, `unit_price`)
- Enums as strings in DB for flexibility (`OPEN`, `PAID`, ...)
- API fields: snake_case for consistency with DB OR camelCase (pick one)
  - Recommendation: **snake_case** across API to match DB.

## DB
- Engine: InnoDB
- Charset/collation: utf8mb4 / utf8mb4_unicode_ci
- Always index search keys: phone, plate, code, created_at

## Transactions
- Any cross-table query/update must be transactional.
- Checkout and inventory movements must use row locks (`lockForUpdate`) to prevent race conditions.

## Timezone
- Store timestamps in UTC in DB
- Convert/display in UI local timezone (VN)
