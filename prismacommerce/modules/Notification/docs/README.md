# Notification Module (M1B-19)

## Goal

The Notification module owns commerce notification contracts, a channel registry
(plugin notification hooks), queued delivery, and built-in database/log channels,
and bridges order events to notifications. It implements the kernel
`NotifierContract`. Depends on the Commerce kernel and the Order module (events).

## Architecture

`modules/Notification` (Commerce Layer). Delivery is out-of-band via a queued
job, so notifying never blocks the request. Channels are pluggable — mail, SMS,
and push are plugins that register against the same registry.

## Contracts

- `Notification` VO (kernel): `type` (e.g. `order.placed`), `recipient`, `data`,
  `channels` (empty = default), `subject`.
- `NotificationChannelContract` (kernel): `key()` + `send(Notification)`.
- `NotifierContract` (kernel): `notify(Notification)` — the entry point.

## Channel registry (`notification.channels` extension point)

`NotificationChannelRegistry` — `register(key, channel, default?)`, `has`, `get`,
`defaultKey`, `keys`. Channels may be instances or container-resolvable class
strings; registrations mirror into the shared `ExtensionRegistry`. Built-in
channels:

- `database` (default): persists a `NotificationRecord` (in-app / audit log).
- `log`: writes to the application log.

## Dispatch

`NotificationDispatcher::notify(n)` (the kernel `NotifierContract`) resolves the
target channels (the notification's own list, or the default) and dispatches a
`SendNotificationJob` per channel. The job resolves the channel from the registry
and calls `send()`.

## Commerce notification builders

`CommerceNotifications` shapes domain payloads into notifications — the
order/cart/customer notification contracts. `orderPlaced()` and
`orderStatusChanged()` are wired now; cart/customer builders are the extension
points for later flows.

## Event wiring

`OrderPlacedEvent` → `order.placed`; `OrderStateChangedEvent` → `order.<state>`.
`OrderNotificationListener` bridges both to the notifier, so placing or
transitioning an order sends a notification.

## Out of scope

- No mail/SMS/push channels (plugins), no recipient email resolution (arrives
  with customer accounts), no admin UI, no per-customer preferences.

## Tests

Channel registry (default/plugin/extension point/unknown); database + log
channels; dispatcher queues per channel + job sends; builder shapes; order event
→ stored notification end-to-end.
