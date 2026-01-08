# 03 — POS workflow

## Quick search
- Search by: phone OR plate
- If not found: quick-create customer/vehicle

## Work Order
- Create WO: status = `OPEN`, link customer + vehicle + branch + created_by
- Add lines:
  - Service line: service_id optional (allow custom)
  - Part line: part_id required
  - Always store `name_snapshot` + `unit_price_snapshot`
- Totals: computed as in `05_calculations.md`

## Checkout (atomic)
Preconditions:
- WO.status == OPEN
- staff discount within limit
- if part lines exist: inventory sufficient (no negative stock)

Transaction steps:
1) Create Invoice (snapshot totals)
2) Create Payment (full amount; MVP)
3) Create StockMovement(type=ISSUE, ref_type=WO, ref_id=wo_id)
4) Create StockMovementLines for each part line
5) Deduct InventoryItem.on_hand
6) Update WO.status to PAID (and optionally auto CLOSED by policy)

Locking:
- After PAID/CLOSED: staff cannot edit lines (Admin-only later if needed).

## Cancel
- OPEN -> CANCELLED
- No invoice/payment/stock issue
