# M1A-08: API Foundation Module

## Goal

Establish the versioned API foundation — `/api/v1`, response envelope, error
contract, endpoint registry, auth/permission integration, rate-limit tiers,
idempotency, and webhook contracts — without any commerce APIs.

## Scope

- `modules/Api` (Integration Layer, depends on `core`, `permission`).
- `api` route group enabled in `bootstrap/app.php` via `routes/api.php`.
- Response envelope, error renderer, force-JSON middleware.
- Endpoint registry + OpenAPI generator + diagnostics endpoints.
- Sanctum auth + permission/token-ability middleware; rate-limit tiers.
- Idempotency middleware; webhook event registry + HMAC signer.
- `config/cors.php`. Retrofit the M1A-07 public settings endpoint to the
  envelope.

## Out of Scope

- Commerce/customer/checkout/payment APIs.
- Async webhook delivery, retries, and delivery logs (V2).
- Full OpenAPI schemas for request/response bodies.

## Architecture

`bootstrap/app.php` registers the `api` group (prepending `ForceJsonResponse`)
and renders `/api/*` exceptions through `ApiExceptionRenderer`. `routes/api.php`
delegates to `modules/Api/Routes/v1.php`. The `ApiRegistry` catalogues endpoint
metadata for diagnostics/OpenAPI.

## Database Schema

No migrations. Idempotency uses the cache; webhook delivery storage is V2.

## APIs

- `GET /api/v1/ping` (public)
- `GET /api/v1/diagnostics` (public)
- `GET /api/v1/openapi.json` (public)
- `GET /api/v1/settings/public` (public, retrofitted to the envelope)
- `GET /api/v1/admin/diagnostics` (auth + `api.access` + `admin:read`)

## Permissions

`api.access` (declared in the Api manifest, aggregated by the Permission seeder).

## Tests

Manifest · envelope · versioning (unversioned fails) · error contract incl.
non-JSON requests · endpoint registry + OpenAPI · diagnostics · admin
auth/permission/token-ability · rate-limit wiring · idempotency replay · webhook
registry + signer.

## Implementation Steps

1. Module + `routes/api.php` + envelope + versioning + error contract + ping.
2. Endpoint registry + `ApiEndpoint` + OpenAPI generator + diagnostics.
3. Sanctum auth + `api.permission` middleware + rate-limit tiers + admin route.
4. Idempotency middleware + webhook contracts + CORS + settings retrofit +
   `ForceJsonResponse`.

## Acceptance Criteria

- API foundation enforces `/api/v1`, standard responses, and diagnostics.
- Admin APIs require auth + permission; token scopes honored.
- Rate-limit, idempotency, and webhook contracts in place.
- No commerce APIs are implemented.
