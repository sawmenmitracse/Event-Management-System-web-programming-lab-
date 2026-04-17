<section class="section-heading">
    <div>
        <span class="eyebrow"><?= htmlspecialchars($event['category']) ?></span>
        <h1><?= htmlspecialchars($event['title']) ?></h1>
    </div>
    <span class="status status-<?= htmlspecialchars($event['status']) ?>"><?= htmlspecialchars(ucfirst($event['status'])) ?></span>
</section>

<section class="detail-layout">
    <article class="panel">
        <div class="detail-grid">
            <p><strong>Organizer:</strong> <?= htmlspecialchars($event['organizer_name']) ?></p>
            <p><strong>Organizer Email:</strong> <?= htmlspecialchars($event['organizer_email']) ?></p>
            <p><strong>Location:</strong> <?= htmlspecialchars($event['location']) ?></p>
            <p><strong>Start:</strong> <?= htmlspecialchars(formatDateTime($event['start_datetime'])) ?></p>
            <p><strong>End:</strong> <?= htmlspecialchars(formatDateTime($event['end_datetime'])) ?></p>
            <p><strong>Seats:</strong> <?= (int) $event['registered_count'] ?> / <?= (int) $event['capacity'] ?></p>
        </div>
        <p class="description"><?= nl2br(htmlspecialchars($event['description'])) ?></p>

        <div class="actions">
            <?php if (isParticipant() && !$isRegistered): ?>
                <form method="post" action="index.php?page=event-register&id=<?= (int) $event['id'] ?>">
                    <input type="hidden" name="_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                    <button class="button button-primary" type="submit">Register for Event</button>
                </form>
            <?php elseif (isParticipant() && $isRegistered): ?>
                <span class="pill">You are registered</span>
            <?php endif; ?>

            <?php if (isOrganizer() && (int) currentUser()['id'] === (int) $event['organizer_id']): ?>
                <a class="button button-secondary" href="index.php?page=event-edit&id=<?= (int) $event['id'] ?>">Edit Event</a>
            <?php endif; ?>
        </div>
    </article>

    <aside class="panel">
        <h2>Attendees</h2>
        <?php if ($canViewAttendees): ?>
            <ul class="attendee-list">
                <?php foreach ($attendees as $attendee): ?>
                    <li>
                        <strong><?= htmlspecialchars($attendee['name']) ?></strong>
                        <span><?= htmlspecialchars($attendee['email']) ?></span>
                    </li>
                <?php endforeach; ?>
                <?php if ($attendees === []): ?>
                    <li>No attendee registrations yet.</li>
                <?php endif; ?>
            </ul>
        <?php else: ?>
            <p class="description">Attendee identities are visible only to the organizer responsible for this event.</p>
        <?php endif; ?>
    </aside>
</section>
