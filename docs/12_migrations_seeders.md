# 12 — Migrations & seeders

## Migration order (recommended)
1) branches
2) users
3) customers
4) vehicles
5) services
6) parts
7) inventory_items
8) work_orders
9) work_order_lines
10) invoices
11) payments
12) stock_movements
13) stock_movement_lines
14) settings (optional)

## Seeders
- Default branch (is_default = true)
- Admin user (email/password from env or fixed for local dev)
- Default settings:
  - max_discount_percent = 10
  - allow_negative_stock = false

## Code generation notes
- Add foreign keys with `onDelete` rules:
  - customer -> vehicles: restrict or cascade (recommend: restrict delete; use soft delete)
  - work_orders -> lines: cascade
  - invoice -> payments: cascade
