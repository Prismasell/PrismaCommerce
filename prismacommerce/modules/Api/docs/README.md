# API Module Foundation

## Goal

M1A-08 introduces `modules/Api`: the versioned API foundation. It establishes the
`/api/v1` contract, a standard response envelope, an error contract, an endpoint
registry, auth/permission integration, rate-limit tiers, idempotency, and webhook
contracts. **No commerce, customer, or checkout APIs** — foundation only.

## Architecture

Integration Layer module depending on `core` and `permission`. The `api` route
group is enabled in `bootstrap/app.php` (`routes/api.php`), which delegates to
the module's versioned routes (`modules/Api/Routes/v1.php`).

## Response Envelope

Every endpoint returns:

```json
{ "success": true, "data": {}, "message": null, "errors": null, "meta": { "version": "v1" } }
```

Build responses with `Modules\Api\Http\Responses\ApiResponse::success()` /
`::error()`.

## Versioning

All endpoints live under `/api/v1`. Unversioned or unknown `/api/*` requests fall
through to a standard 404 envelope. Never break `v1` responses after release.

## Error Contract

`/api/*` failures render as the envelope with the right status (validation 422,
unauthenticated 401, forbidden 403, not found 404, throttled 429, server 500),
via `ApiExceptionRenderer`. `ForceJsonResponse` guarantees API requests are
treated as JSON (no web-login redirects).

## Endpoint Registry & OpenAPI

`ApiRegistryContract` catalogues endpoints (`ApiEndpoint`: method, uri, name,
permission, public, deprecated, summary). `OpenApiGenerator` produces a minimal
OpenAPI 3.1 document. Surfaced at:

- `GET /api/v1/diagnostics` — registered public endpoints + counts.
- `GET /api/v1/openapi.json` — minimal OpenAPI document.

## Auth, Permissions & Token Scopes

Admin/integration endpoints use `auth:sanctum` plus the `api.permission`
middleware: `->middleware('api.permission:<permission>,<token-ability>')`. The
token ability integrates with the M1A-06 token-scope registry. Example:
`GET /api/v1/admin/diagnostics` requires `api.access` + the `admin:read` ability.

## Rate Limiting

Named limiters: `api` (default, 60/min), `api-public` (60/min by IP),
`api-admin` (120/min), `api-integration` (300/min). Apply with `throttle:<name>`.

## Idempotency

`api.idempotent` middleware: when an `Idempotency-Key` header is present on an
unsafe request, the first successful response is cached and replayed for repeats
(`Idempotency-Replayed: true`).

## Webhooks (foundation)

`WebhookEventRegistryContract` (event catalogue) and `WebhookSignerContract`
(`HmacWebhookSigner`, `sha256=…`). Delivery, retries, and logs are V2.

## CORS

`config/cors.php` applies to `api/*`; allowed origins come from
`CORS_ALLOWED_ORIGINS` (comma-separated). Avoid `*` in production.

## Tests

Manifest · envelope · unversioned fails · error contract (incl. non-JSON
requests) · registry/OpenAPI · diagnostics · admin auth/permission/token-ability
· rate-limit wiring · idempotency replay · webhook registry/signer.

## Acceptance Criteria

- `/api/v1` enforced; standard envelope and error contracts.
- Admin APIs require auth + permission; token scopes honored.
- Rate-limit, idempotency, and webhook contracts in place.
- No commerce APIs.
