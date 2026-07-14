# M1B-19: Commerce Notifications

Nineteenth milestone of the M1B Commerce Foundation phase (roadmap v2.1).
Introduces the kernel `NotifierContract` and the notification delivery layer.

## Goal

Order/cart/customer notification contracts, queued notifications, and plugin
notification hooks.

## Scope (delivered)

Kernel:

- `Notification` VO; `NotificationChannelContract`; `NotifierContract`.

`modules/Notification` (depends `commerce`, `order`):

- `NotificationChannelRegistry` — the `notification.channels` extension point
  (plugin notification hooks); mirrored into the shared `ExtensionRegistry`.
- Built-in `DatabaseNotificationChannel` (default; `notifications` table) and
  `LogNotificationChannel`.
- `NotificationDispatcher implements NotifierContract` — queues a
  `SendNotificationJob` per target channel (queued notifications).
- `CommerceNotifications` builders — the order/cart/customer notification
  contracts (order wired; cart/customer are extension points).
- `OrderNotificationListener` bridges `OrderPlacedEvent`/`OrderStateChangedEvent`
  to the notifier.

## Merge-gate alignment

- **Extensible**: channels register by key without editing core; recorded in the
  extension registry.
- **Non-blocking**: delivery is queued out of band.
- **Auditable**: the database channel logs every notification.
- **Contract-driven**: publishes through the kernel `NotifierContract`; any
  builder can produce a notification.

## Out of Scope (enforced)

- No mail/SMS/push channels (plugins), no recipient email resolution (customer
  accounts later), no admin UI or per-customer preferences.
- M1B-20 not started.

## Tests

Channel registry (default/plugin/extension point/unknown); database + log
channels; dispatcher queues per channel + job delivers; builder shapes; order
event → stored notification end-to-end.

## Next

M1B-20 M1B Stabilization (full regression, docs, upgrade notes, compatibility
review, release readiness) — the final M1B milestone; not started.
