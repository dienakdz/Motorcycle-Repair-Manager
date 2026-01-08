# 04 — Data model (MySQL) — field-level

Conventions:
- PK: BIGINT UNSIGNED AUTO_INCREMENT
- Timestamps: `created_at`, `updated_at`
- Soft delete for catalog: `deleted_at`
- Money: `DECIMAL(12,2)`

## branches
- id, name, address?, phone?, is_default

## users
- id, name, email (unique), password, role (ADMIN/STAFF), is_active

## customers
- id, name (required), phone (nullable, index), email?, address?, note?

## vehicles
- id, customer_id, plate (unique), brand?, model?, year?, color?, vin?, engine_no?, odometer?

## services
- id, name, default_price, active, deleted_at

## parts
- id, sku? (optional unique), name, unit?, default_price, active, deleted_at
- index: name

## inventory_items
- id, branch_id, part_id, on_hand (DECIMAL(12,2) or INT), min_level
- unique: (branch_id, part_id)

## work_orders
- id, code (unique), branch_id, customer_id, vehicle_id, status
- odometer?, note?, created_by
- indexes: (branch_id, created_at), status

## work_order_lines
- id, work_order_id, type (SERVICE/PART)
- service_id? part_id? (nullable by type)
- name_snapshot, unit_price, qty
- discount_type, discount_value
- tax_rate (default 0), tax_amount (default 0)
- line_total
- indexes: work_order_id, type

## invoices
- id, code (unique), branch_id, work_order_id (unique 1-1)
- subtotal, discount_total, tax_total, total
- paid_total, status (UNPAID/PARTIALLY_PAID/PAID)
- created_by

## payments
- id, invoice_id, method (CASH/BANK/QR/OTHER), amount, paid_at, note?

## stock_movements
- id, branch_id, type (RECEIVE/ISSUE/ADJUST)
- ref_type (WO/MANUAL/...), ref_id, note?
- created_by, created_at

## stock_movement_lines
- id, stock_movement_id, part_id, qty
- unit_cost? (phase-2)
