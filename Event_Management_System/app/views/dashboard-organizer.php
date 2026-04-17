<section class="section-heading">
    <div>
        <span class="eyebrow">Organizer workspace</span>
        <h1>Your Events</h1>
    </div>
    <a class="button button-primary" href="index.php?page=event-create">Create Event</a>
</section>

<section class="stack">
    <?php if ($events === []): ?>
        <div class="panel empty-state">
            <h2>No events yet</h2>
            <p>Create your first seminar, workshop, or meeting to start accepting participants.</p>
        </div>
    <?php endif; ?>

    <?php foreach ($events as $event): ?>
        <article class="table-card">
            <div class="table-card-header">
                <div>
                    <span class="status status-<?= htmlspecialchars($event['status']) ?>"><?= htmlspecialchars(ucfirst($event['status'])) ?></span>
                    <h2><?= htmlspecialchars($event['title']) ?></h2>
                </div>
                <div class="actions">
                    <a class="button button-secondary" href="index.php?page=event-edit&id=<?= (int) $event['id'] ?>">Edit</a>
                    <a class="button button-danger" href="index.php?page=event-delete&id=<?= (int) $event['id'] ?>">Delete</a>
                </div>
            </div>
            <div class="detail-grid">
                <p><strong>When:</strong> <?= htmlspecialchars(formatDateTime($event['start_datetime'])) ?></p>
                <p><strong>Where:</strong> <?= htmlspecialchars($event['location']) ?></p>
                <p><strong>Registrations:</strong> <?= (int) $event['registered_count'] ?> / <?= (int) $event['capacity'] ?></p>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<section class="section-heading">
    <div>
        <span class="eyebrow">Live registrations</span>
        <h2>Participant activity</h2>
    </div>
</section>

<section class="panel">
    <div class="table-wrapper">
        <table>
            <thead>
            <tr>
                <th>Participant</th>
                <th>Email</th>
                <th>Event</th>
                <th>Registered At</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($registrations as $registration): ?>
                <tr>
                    <td><?= htmlspecialchars($registration['participant_name']) ?></td>
                    <td><?= htmlspecialchars($registration['participant_email']) ?></td>
                    <td><?= htmlspecialchars($registration['event_title']) ?></td>
                    <td><?= htmlspecialchars(formatDateTime($registration['registered_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($registrations === []): ?>
                <tr>
                    <td colspan="4">No participants have registered yet.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
