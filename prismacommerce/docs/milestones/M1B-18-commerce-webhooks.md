# M1B-18: Commerce Webhooks

Eighteenth milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends
on M1B-13 and implements the kernel `WebhookPublisherContract`, building on the
M1A-08 webhook signer + event registry.

## Goal

Signed commerce webhooks, delivery logs, retries, and event subscriptions.

## Scope (delivered, `modules/Webhook`)

- `webhook_subscriptions` (url, per-sub secret, events list or `*`, is_active) and
  `webhook_deliveries` (event, payload, status, attempts, response_code,
  signature, last_error, next_attempt_at, delivered_at) — module-owned
  migrations; `WebhookSubscription` / `WebhookDelivery` models.
- `WebhookPublisher implements WebhookPublisherContract`: fans an event out to
  matching active subscriptions, logging a delivery and queuing `DeliverWebhookJob`
  for each.
- `WebhookSender`: HMAC-signs the envelope (M1A-08 `HmacWebhookSigner`,
  `X-Prisma-Signature: sha256=…`) and POSTs; records the outcome. Failures count
  the attempt and schedule an exponential-backoff retry up to `max_attempts`.
- `php artisan webhooks:retry` re-attempts due deliveries.
- Wiring: `OrderPlacedEvent` / `OrderStateChangedEvent` → publisher; commerce
  events advertised in the `WebhookEventRegistry`.

## Merge-gate alignment

- **Signed**: every delivery is HMAC-signed with the subscription secret;
  receivers verify with the shared signer.
- **Auditable**: every attempt is a delivery-log row (status, attempts, response,
  error).
- **Resilient**: out-of-band queued delivery + capped, backed-off retries.
- **Extensible**: publishes through the kernel contract; any commerce event that
  implements `CommerceEventContract` can be bridged.

## Out of Scope (enforced)

- No admin/API UI for subscription management (model/config for now).
- No inbound webhook receiving (provider callbacks live in payment/shipping
  plugins).
- M1B-19 not started.

## Tests

Models + subscription matching; publish fan-out to matching subs; sender
sign+deliver (2xx) and fail+retry (5xx); retries stop at max_attempts;
`webhooks:retry`; order event → delivered webhook end-to-end.

## Next

M1B-19 — next roadmap milestone — not started.
