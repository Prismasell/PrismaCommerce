# Webhook Module (M1B-18)

## Goal

The Webhook module delivers versioned commerce events to external subscribers:
event subscriptions, HMAC-signed delivery, delivery logs, and retries with
backoff. It implements the kernel `WebhookPublisherContract` and builds on the
M1A-08 webhook signer + event registry. Depends on the Commerce kernel, the API
module (signer/registry), and the Order module (events).

## Architecture

`modules/Webhook` (Commerce Layer). Delivery is out-of-band via a queued job, so
publishing never blocks the request. Signing reuses `HmacWebhookSigner`
(`sha256=<hex>`) with each subscription's own secret.

## Models & Schema

- `WebhookSubscription` (`webhook_subscriptions`): public id, `url`, `secret`,
  `events` (list of names or `['*']`), `is_active`; `subscribesTo(event)`.
- `WebhookDelivery` (`webhook_deliveries`): public id, subscription, `event`,
  `payload`, `status` (`pending`/`delivered`/`failed`), `attempts`,
  `response_code`, `signature`, `last_error`, `next_attempt_at`, `delivered_at` —
  the delivery log.

## Publish → deliver

- `WebhookPublisher::publish(event, payload)` (the kernel contract): fans the
  event out to every active subscription that `subscribesTo` it, creating a
  `WebhookDelivery` and dispatching `DeliverWebhookJob` for each.
- `WebhookSender::attempt(delivery)`: builds the envelope
  (`{id, event, created_at, data}`), signs it (`X-Prisma-Signature: sha256=…`),
  and POSTs with `X-Prisma-Event` / `X-Prisma-Delivery` headers. 2xx →
  `delivered`; otherwise `failed` with the attempt counted and a retry scheduled.

## Retries

Failures schedule `next_attempt_at` with exponential backoff (60s, 120s, 240s, …
capped at 1h) until `prisma-webhooks.max_attempts` (default 5). `php artisan
webhooks:retry` re-attempts deliveries whose window is due (run on a schedule).

## Event wiring

`OrderPlacedEvent` and `OrderStateChangedEvent` (both `CommerceEventContract`) are
bridged to the publisher via `PublishCommerceEvent`, so placing/transitioning an
order fans out to subscribers. The subscribable events
(`commerce.order.created`/`confirmed`/`processing`/`completed`/`cancelled`/`closed`)
are advertised in the `WebhookEventRegistry`.

## Out of scope

- No admin/API UI for managing subscriptions (created via model/config for now).
- No inbound webhook receiving (that is provider callbacks in the Payment/Shipping
  plugins).

## Tests

Models + subscription matching; publish fans out to matching subs only; sender
signs + delivers (2xx) and fails + schedules retry (5xx); retries stop at
max_attempts; `webhooks:retry` resends due deliveries; order event → delivered
webhook end-to-end.
