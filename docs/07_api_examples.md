# 07 — API examples (request/response JSON)

## 7.1 Login
POST `/api/auth/login`
Request:
```json
{ "email": "admin@example.com", "password": "secret" }
```
Response 200:
```json
{
  "access_token": "jwt-token-here",
  "token_type": "Bearer",
  "expires_in": 3600,
  "user": { "id": 1, "name": "Admin", "role": "ADMIN" }
}
```

## 7.2 Me
GET `/api/auth/me`
Header: `Authorization: Bearer <token>`
Response 200:
```json
{ "id": 1, "name": "Admin", "email": "admin@example.com", "role": "ADMIN" }
```

## 7.3 Create customer
POST `/api/customers`
```json
{ "name": "Nguyen Van A", "phone": "0909123456", "address": "HCM" }
```

## 7.4 Create vehicle
POST `/api/vehicles`
```json
{
  "customer_id": 10,
  "plate": "59A1-123.45",
  "brand": "Honda",
  "model": "Vision",
  "year": 2022,
  "odometer": 12000
}
```

## 7.5 Create work order
POST `/api/work-orders`
```json
{
  "branch_id": 1,
  "customer_id": 10,
  "vehicle_id": 20,
  "odometer": 12100,
  "note": "Noise on front wheel"
}
```

## 7.6 Add service line
POST `/api/work-orders/100/lines`
```json
{
  "type": "SERVICE",
  "service_id": 5,
  "name_snapshot": "Oil change",
  "qty": 1,
  "unit_price": 80000,
  "discount_type": "PERCENT",
  "discount_value": 0
}
```

## 7.7 Add part line
POST `/api/work-orders/100/lines`
```json
{
  "type": "PART",
  "part_id": 9,
  "name_snapshot": "Brake pad",
  "qty": 1,
  "unit_price": 120000,
  "discount_type": "PERCENT",
  "discount_value": 0
}
```

## 7.8 Checkout success
POST `/api/work-orders/100/checkout`
```json
{
  "payment": { "method": "CASH", "amount": 200000 }
}
```
Response 200:
```json
{
  "work_order": { "id": 100, "status": "PAID" },
  "invoice": { "id": 300, "code": "INV-000300", "total": 200000, "status": "PAID" },
  "payment": { "id": 500, "amount": 200000, "method": "CASH" }
}
```

## 7.9 Checkout fail (insufficient stock)
Response 422:
```json
{
  "error": {
    "code": "INSUFFICIENT_STOCK",
    "message": "Insufficient stock for part_id=9",
    "details": { "part_id": 9, "on_hand": 0, "requested": 1 }
  }
}
```
