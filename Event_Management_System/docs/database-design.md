# Database Design

## Entity Overview

### `users`
Stores all authenticated accounts.

| Field | Type | Purpose |
| --- | --- | --- |
| `id` | INT PK | Unique user identifier |
| `name` | VARCHAR | Full name of the user |
| `email` | VARCHAR UNIQUE | Login credential and contact address |
| `password_hash` | VARCHAR | Secure hashed password |
| `role` | ENUM | Either `organizer` or `participant` |
| `created_at` | TIMESTAMP | Account creation timestamp |

### `events`
Stores every seminar, workshop, or meeting created by an organizer.

| Field | Type | Purpose |
| --- | --- | --- |
| `id` | INT PK | Unique event identifier |
| `organizer_id` | INT FK | Creator of the event |
| `title` | VARCHAR | Event name |
| `category` | VARCHAR | Event type classification |
| `location` | VARCHAR | Venue or meeting location |
| `capacity` | INT | Maximum participant count |
| `start_datetime` | DATETIME | Start schedule |
| `end_datetime` | DATETIME | End schedule |
| `description` | TEXT | Rich event summary |
| `status` | ENUM | `scheduled`, `open`, `closed`, or `canceled` |
| `created_at` | TIMESTAMP | Creation timestamp |
| `updated_at` | TIMESTAMP | Last update timestamp |

### `registrations`
Implements the many-to-many relationship between participants and events.

| Field | Type | Purpose |
| --- | --- | --- |
| `id` | INT PK | Unique registration identifier |
| `event_id` | INT FK | Registered event |
| `participant_id` | INT FK | Registered participant |
| `registered_at` | TIMESTAMP | Registration timestamp |

## Relationship Summary

1. One organizer can create many events.
2. One event can have many participant registrations.
3. One participant can register for many events.
4. The `registrations` table resolves the many-to-many relationship between `users` and `events`.

## Integrity Constraints

1. `email` is unique to prevent duplicate accounts.
2. `role` is restricted to valid role values using a `CHECK` constraint.
3. `capacity` must be greater than zero.
4. `(event_id, participant_id)` is unique to prevent duplicate registrations.
5. Foreign keys use `ON DELETE CASCADE` so dependent records are removed safely when a user or event is deleted.

## Text ERD

`users (1 organizer) -> (many) events`

`users (1 participant) -> (many) registrations -> (many to 1) events`
