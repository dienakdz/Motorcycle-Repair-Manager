# 08 — Acceptance criteria (MVP)

1) Staff can log in via JWT and call `/auth/me`.
2) Staff can create customer + vehicle, and find them via phone/plate.
3) Staff can create a Work Order (OPEN), add service/part lines, and totals are correct.
4) Checkout creates invoice + payment (full) and deducts inventory:
   - if stock is insufficient → checkout blocked
   - checkout is atomic (DB transaction)
5) After PAID/CLOSED, Staff cannot edit line items.
6) Admin can view revenue report by date range.
7) Low-stock report lists parts where on_hand <= min_level.
