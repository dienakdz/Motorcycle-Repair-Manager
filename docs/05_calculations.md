# 05 — Calculations (money, totals, rounding)

Money type: `DECIMAL(12,2)` (VND).  
Rounding rule: round to 2 decimals at each line calculation and invoice total aggregation.

## 5.1 Line total
Inputs:
- qty
- unit_price
- discount_type: `PERCENT` or `AMOUNT`
- discount_value
- tax_rate (MVP default 0)

Steps:
1) `gross = qty * unit_price`
2) discount:
   - if PERCENT: `discount_amount = gross * (discount_value / 100)`
   - if AMOUNT: `discount_amount = discount_value`
   - clamp: `discount_amount <= gross`
3) `net = gross - discount_amount`
4) tax:
   - `tax_amount = net * (tax_rate / 100)`
5) `line_total = net + tax_amount`

All intermediate values are rounded to 2 decimals.

## 5.2 Invoice totals
- `subtotal = sum(line_total)`
- `discount_total = sum(discount_amount)` (store at line or re-calc)
- `tax_total = sum(tax_amount)`
- `total = subtotal` (if you define subtotal as line_total already) OR:
  - alternative: subtotal = sum(net), then total = subtotal + tax_total

Pick one consistent method and implement it everywhere.
**Recommendation for MVP**: store per-line `discount_amount` and `tax_amount`, then:
- `subtotal = sum(qty * unit_price)`
- `discount_total = sum(discount_amount)`
- `tax_total = sum(tax_amount)`
- `total = subtotal - discount_total + tax_total`

## 5.3 Staff discount limit
- If role == Staff and any line has `discount_type=PERCENT`:
  - `discount_value <= settings.max_discount_percent`
- If `discount_type=AMOUNT`, either:
  - convert to % against gross and compare, OR
  - disallow AMOUNT for staff (optional)
MVP recommendation: allow AMOUNT only for Admin OR enforce % equivalent check.

## 5.4 Inventory qty decimals
Parts qty can be:
- integer quantities (recommended for most motorcycle parts)
- OR decimal quantities (rare)
MVP recommendation: use DECIMAL(12,2) for qty fields to stay flexible.
