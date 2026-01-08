# 06 — API contract (MVP)

Base: `/api`  
Auth: `Authorization: Bearer <jwt_token>`

## Common
- Content-Type: application/json
- Error format: see `15_errors_pagination.md`
- Pagination (lists): use `?page=1&per_page=20` (see `15_errors_pagination.md`)

## Auth (JWT)
- POST `/auth/login`
- GET  `/auth/me`
- POST `/auth/logout` (optional)

## Customers
- GET  `/customers?q=&phone=`
- POST `/customers`
- GET  `/customers/{id}`
- PATCH `/customers/{id}`

## Vehicles
- GET  `/vehicles?q=&plate=`
- POST `/vehicles`
- GET  `/vehicles/{id}`
- PATCH `/vehicles/{id}`

## Quick search
- GET `/search?phone=&plate=`

## Catalog
- GET/POST `/services`
- GET/PATCH `/services/{id}`
- GET/POST `/parts`
- GET/PATCH `/parts/{id}`

## Work Orders
- GET   `/work-orders?from=&to=&status=&q=`
- POST  `/work-orders`
- GET   `/work-orders/{id}`
- PATCH `/work-orders/{id}`
- POST  `/work-orders/{id}/lines`
- PATCH `/work-orders/{id}/lines/{lineId}`
- DELETE `/work-orders/{id}/lines/{lineId}`
- POST  `/work-orders/{id}/checkout`

## Inventory
- GET  `/inventory?branch_id=&part_id=`
- POST `/stock-movements/receive`
- POST `/stock-movements/adjust`

## Reports (Admin)
- GET `/reports/revenue?from=&to=&branch_id=`
- GET `/reports/top-parts?from=&to=&branch_id=`
- GET `/reports/inventory-low?branch_id=`
