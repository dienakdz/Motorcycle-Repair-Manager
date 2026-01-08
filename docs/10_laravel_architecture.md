# 10 — Laravel architecture & conventions (for code generation)

## Structure
- Controllers: thin, only request validation + response formatting
- Services: business logic (WorkOrderService, CheckoutService, InventoryService)
- Repositories (optional): if you want to isolate DB queries; otherwise use Eloquent in Services
- FormRequest: validation for create/update endpoints
- Resources (API): response shaping (Laravel API Resources)

## Transactions
- Use `DB::transaction(function () { ... })` for:
  - checkout
  - receive stock
  - adjust stock
  - any operation updating multiple tables

## Locks / concurrency
- When deducting stock, use row-level locking:
  - `SELECT ... FOR UPDATE` (Eloquent: `lockForUpdate()`)
- Prevent double checkout by verifying WO status inside transaction.

## Testing
- Feature tests for:
  - auth
  - create WO
  - checkout success/fail insufficient stock
