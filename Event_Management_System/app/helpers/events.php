<?php

declare(strict_types=1);

function dashboardMetrics(): array
{
    $pdo = db();

    return [
        'events' => (int) $pdo->query('SELECT COUNT(*) FROM events')->fetchColumn(),
        'organizers' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'organizer'")->fetchColumn(),
        'participants' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'participant'")->fetchColumn(),
        'registrations' => (int) $pdo->query('SELECT COUNT(*) FROM registrations')->fetchColumn(),
    ];
}

function allEvents(int $limit = 0): array
{
    $sql = <<<SQL
        SELECT events.*,
               users.name AS organizer_name,
               COUNT(registrations.id) AS registered_count
        FROM events
        INNER JOIN users ON users.id = events.organizer_id
        LEFT JOIN registrations ON registrations.event_id = events.id
        GROUP BY events.id
        ORDER BY events.start_datetime ASC
    SQL;

    if ($limit > 0) {
        $sql .= ' LIMIT ' . (int) $limit;
    }

    return db()->query($sql)->fetchAll();
}

function findEventById(int $eventId): ?array
{
    $statement = db()->prepare(
        <<<SQL
        SELECT events.*,
               users.name AS organizer_name,
               users.email AS organizer_email,
               COUNT(registrations.id) AS registered_count
        FROM events
        INNER JOIN users ON users.id = events.organizer_id
        LEFT JOIN registrations ON registrations.event_id = events.id
        WHERE events.id = :event_id
        GROUP BY events.id
        LIMIT 1
        SQL
    );
    $statement->execute(['event_id' => $eventId]);
    $event = $statement->fetch();

    return $event ?: null;
}

function organizerEvents(int $organizerId): array
{
    $statement = db()->prepare(
        <<<SQL
        SELECT events.*,
               COUNT(registrations.id) AS registered_count
        FROM events
        LEFT JOIN registrations ON registrations.event_id = events.id
        WHERE events.organizer_id = :organizer_id
        GROUP BY events.id
        ORDER BY events.start_datetime ASC
        SQL
    );
    $statement->execute(['organizer_id' => $organizerId]);

    return $statement->fetchAll();
}

function participantRegistrations(int $participantId): array
{
    $statement = db()->prepare(
        <<<SQL
        SELECT registrations.registered_at,
               events.*,
               users.name AS organizer_name
        FROM registrations
        INNER JOIN events ON events.id = registrations.event_id
        INNER JOIN users ON users.id = events.organizer_id
        WHERE registrations.participant_id = :participant_id
        ORDER BY events.start_datetime ASC
        SQL
    );
    $statement->execute(['participant_id' => $participantId]);

    return $statement->fetchAll();
}

function organizerRegistrations(int $organizerId): array
{
    $statement = db()->prepare(
        <<<SQL
        SELECT registrations.registered_at,
               participants.name AS participant_name,
               participants.email AS participant_email,
               events.title AS event_title
        FROM registrations
        INNER JOIN events ON events.id = registrations.event_id
        INNER JOIN users AS participants ON participants.id = registrations.participant_id
        WHERE events.organizer_id = :organizer_id
        ORDER BY registrations.registered_at DESC
        SQL
    );
    $statement->execute(['organizer_id' => $organizerId]);

    return $statement->fetchAll();
}

function createEvent(int $organizerId, array $payload): void
{
    $statement = db()->prepare(
        'INSERT INTO events (organizer_id, title, category, location, capacity, start_datetime, end_datetime, description, status, updated_at)
         VALUES (:organizer_id, :title, :category, :location, :capacity, :start_datetime, :end_datetime, :description, :status, CURRENT_TIMESTAMP)'
    );

    $statement->execute([
        'organizer_id' => $organizerId,
        'title' => $payload['title'],
        'category' => $payload['category'],
        'location' => $payload['location'],
        'capacity' => $payload['capacity'],
        'start_datetime' => $payload['start_datetime'],
        'end_datetime' => $payload['end_datetime'],
        'description' => $payload['description'],
        'status' => $payload['status'],
    ]);
}

function updateEvent(int $eventId, array $payload): void
{
    $statement = db()->prepare(
        'UPDATE events
         SET title = :title,
             category = :category,
             location = :location,
             capacity = :capacity,
             start_datetime = :start_datetime,
             end_datetime = :end_datetime,
             description = :description,
             status = :status,
             updated_at = CURRENT_TIMESTAMP
         WHERE id = :id'
    );

    $statement->execute([
        'id' => $eventId,
        'title' => $payload['title'],
        'category' => $payload['category'],
        'location' => $payload['location'],
        'capacity' => $payload['capacity'],
        'start_datetime' => $payload['start_datetime'],
        'end_datetime' => $payload['end_datetime'],
        'description' => $payload['description'],
        'status' => $payload['status'],
    ]);
}

function deleteEvent(int $eventId): void
{
    $statement = db()->prepare('DELETE FROM events WHERE id = :id');
    $statement->execute(['id' => $eventId]);
}

function participantRegisteredForEvent(int $participantId, int $eventId): bool
{
    $statement = db()->prepare(
        'SELECT COUNT(*) FROM registrations WHERE event_id = :event_id AND participant_id = :participant_id'
    );
    $statement->execute(['event_id' => $eventId, 'participant_id' => $participantId]);

    return (int) $statement->fetchColumn() > 0;
}

function registerForEvent(int $participantId, int $eventId): array
{
    $event = findEventById($eventId);

    if (!$event) {
        return ['status' => 'error', 'message' => 'That event could not be found.'];
    }

    if ((int) $event['organizer_id'] === $participantId) {
        return ['status' => 'error', 'message' => 'Organizers cannot register for their own events with a participant account.'];
    }

    if (participantRegisteredForEvent($participantId, $eventId)) {
        return ['status' => 'error', 'message' => 'You are already registered for this event.'];
    }

    if (in_array($event['status'], ['closed', 'canceled'], true)) {
        return ['status' => 'error', 'message' => 'Registration is unavailable because the event is not open.'];
    }

    if ((int) $event['registered_count'] >= (int) $event['capacity']) {
        return ['status' => 'error', 'message' => 'This event has reached full capacity.'];
    }

    $statement = db()->prepare(
        'INSERT INTO registrations (event_id, participant_id) VALUES (:event_id, :participant_id)'
    );
    $statement->execute(['event_id' => $eventId, 'participant_id' => $participantId]);

    return ['status' => 'success', 'message' => 'You have been registered successfully.'];
}

function cancelRegistration(int $participantId, int $eventId): void
{
    $statement = db()->prepare(
        'DELETE FROM registrations WHERE event_id = :event_id AND participant_id = :participant_id'
    );
    $statement->execute(['event_id' => $eventId, 'participant_id' => $participantId]);
}

function eventAttendees(int $eventId): array
{
    $statement = db()->prepare(
        <<<SQL
        SELECT users.name, users.email, registrations.registered_at
        FROM registrations
        INNER JOIN users ON users.id = registrations.participant_id
        WHERE registrations.event_id = :event_id
        ORDER BY registrations.registered_at ASC
        SQL
    );
    $statement->execute(['event_id' => $eventId]);

    return $statement->fetchAll();
}
