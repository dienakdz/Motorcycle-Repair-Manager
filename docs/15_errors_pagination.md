# 15 — Errors, validation, pagination

## Error format (uniform)
Return JSON:
```json
{
  "error": {
    "code": "STRING_CODE",
    "message": "Human readable message",
    "details": {}
  }
}
```

## Validation errors (422)
```json
{
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "Validation failed",
    "details": {
      "field": ["The field is required"]
    }
  }
}
```

## Pagination
For list endpoints:
- Request: `GET /resource?page=1&per_page=20&q=...`
- Response:
```json
{
  "data": [],
  "meta": {
    "page": 1,
    "per_page": 20,
    "total": 123,
    "total_pages": 7
  }
}
```

## Common domain errors
- `INSUFFICIENT_STOCK` (422)
- `WORK_ORDER_NOT_OPEN` (409)
- `DISCOUNT_LIMIT_EXCEEDED` (403)
