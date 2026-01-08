# 02 — Roles & permissions

## Roles
- Admin
- Staff

## Admin can
- manage users
- manage settings (feature flags)
- manage catalog (services/parts)
- inventory receive/adjust (and later overrides)
- view reports
- phase-2 sensitive actions: negative stock override, refunds

## Staff can
- create/search customers + vehicles
- create/update work orders while `OPEN`
- manage line items while `OPEN` (add/edit/delete)
- checkout (pay full) if:
  - stock is sufficient
  - discount within staff limit
