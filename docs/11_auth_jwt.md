# 11 — JWT auth (tymon/jwt-auth)

This project uses **tymon/jwt-auth** for JWT Bearer authentication.

## Install
```bash
composer require tymon/jwt-auth
php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"
php artisan jwt:secret
```

## Configure
- In `.env`:
  - `JWT_SECRET=...`
  - `JWT_TTL=60` (minutes) (choose your value)
- In `config/auth.php`:
  - define `guards.api` using driver `jwt`
  - provider `users`

## Middleware
- Protect routes with `auth:api`
- Add role middleware:
  - `role:admin` for Admin-only endpoints
  - `role:staff` or default allow for Staff

## Endpoints
- `POST /api/auth/login`: verify credentials, return access_token
- `GET  /api/auth/me`: return current user
- `POST /api/auth/logout`: optional; simplest is client-side remove token.
  - Blacklisting can be phase-2 if needed.

## Notes
- Token goes in header: `Authorization: Bearer <token>`
- Do not store JWT in localStorage if you worry about XSS; consider HttpOnly cookies later.
