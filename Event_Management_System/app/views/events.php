<section class="section-heading">
    <div>
        <span class="eyebrow">Event directory</span>
        <h1>All Events</h1>
    </div>
    <?php if (isOrganizer()): ?>
        <a class="button button-primary" href="index.php?page=event-create">Create Event</a>
    <?php endif; ?>
</section>

<section class="stack">
    <?php foreach ($events as $event): ?>
        <article class="table-card">
            <div class="table-card-header">
                <div>
                    <span class="status status-<?= htmlspecialchars($event['status']) ?>"><?= htmlspecialchars(ucfirst($event['status'])) ?></span>
                    <h2><?= htmlspecialchars($event['title']) ?></h2>
                </div>
                <a class="button button-secondary" href="index.php?page=event-view&id=<?= (int) $event['id'] ?>">View Details</a>
            </div>
            <div class="detail-grid">
                <p><strong>Organizer:</strong> <?= htmlspecialchars($event['organizer_name']) ?></p>
                <p><strong>Category:</strong> <?= htmlspecialchars($event['category']) ?></p>
                <p><strong>Venue:</strong> <?= htmlspecialchars($event['location']) ?></p>
                <p><strong>Schedule:</strong> <?= htmlspecialchars(formatDateTime($event['start_datetime'])) ?></p>
                <p><strong>Capacity:</strong> <?= (int) $event['registered_count'] ?> / <?= (int) $event['capacity'] ?></p>
            </div>
        </article>
    <?php endforeach; ?>
</section>
