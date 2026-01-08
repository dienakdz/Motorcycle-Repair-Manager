# 00 — Overview (Codex build guide)

Project: **Motorcycle Repair Manager**  
Version: **v1.0**  
Date: 2026-01-08

## Goal (MVP)
A shop POS-style workflow to:
- search/create Customer + Vehicle
- create Work Orders (WO) with service/part lines
- checkout to Invoice + Payment
- deduct inventory for parts
- basic Admin reports (revenue, top parts, low stock)

## Locked tech choices
- Backend: **Laravel API**
- DB: **MySQL (InnoDB, utf8mb4)**
- Auth: **JWT Bearer** using **tymon/jwt-auth**
- Money: **DECIMAL(12,2)** (VND; no currency conversion in MVP)
- Transaction: **all multi-table operations must run inside DB transactions**
- Conventions: follow Laravel + PSR-12 + project naming conventions (see `14_conventions.md`)

## Recommended build order
1) JWT auth + RBAC middleware
2) Migrations + seed default branch + admin user
3) Customers/Vehicles CRUD + quick search
4) Work Orders + line items + totals
5) Checkout transaction: invoice + payment + stock issue (deduct inventory)
6) Inventory receive/adjust + low stock
7) Reports (Admin)
