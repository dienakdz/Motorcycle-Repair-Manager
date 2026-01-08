# 01 — Locked decisions (scale-friendly)

## Domain decisions
- Entities in MVP: **Customer**, **Vehicle**, **WorkOrder**, **WorkOrderLine**, **Invoice**, **Payment**, **Part**, **Service**, **InventoryItem**, **StockMovement**
- WorkOrder statuses (v1): `OPEN`, `PAID`, `CLOSED`, `CANCELLED` (extensible later)
- Quote is not a separate entity: an `OPEN` work order with lines is the quote.
- Phone is NOT unique (indexed + duplicate warning). Plate is unique (normalized).
- Inventory cannot go negative in v1. Admin override is phase-2 (feature flag prepared).
- `branch_id` exists from day 1; MVP uses a default branch seed.

## Discounts
- Discount is per line item.
- `discount_type`: `PERCENT` | `AMOUNT`
- Staff limited by percent: setting `max_discount_percent` (default 10). Admin unlimited.

## Payments
- DB supports multiple payments per invoice (`paid_total` and invoice `status`).
- MVP UI can start with “Pay full”.

## Refunds
- Phase-2 (not in MVP).

## Money & rounding
- Use `DECIMAL(12,2)` everywhere for monetary columns.
- Rounding: keep 2 decimals, using standard rounding at calculation boundaries (see `05_calculations.md`).

## Transactions
- Any operation that touches more than 1 table must be wrapped in a DB transaction.
  Example: checkout (invoice + payment + stock movement + inventory deduction + work order status update).
