<section class="section-heading">
    <div>
        <span class="eyebrow">Participant workspace</span>
        <h1>Your Registrations</h1>
    </div>
    <a class="button button-primary" href="index.php?page=events">Find more events</a>
</section>

<section class="stack">
    <?php if ($registrations === []): ?>
        <div class="panel empty-state">
            <h2>No registrations yet</h2>
            <p>Browse the event directory and register for the opportunities that match your interests.</p>
        </div>
    <?php endif; ?>

    <?php foreach ($registrations as $event): ?>
        <article class="table-card">
            <div class="table-card-header">
                <div>
                    <span class="status status-<?= htmlspecialchars($event['status']) ?>"><?= htmlspecialchars(ucfirst($event['status'])) ?></span>
                    <h2><?= htmlspecialchars($event['title']) ?></h2>
                </div>
                <form method="post" action="index.php?page=event-cancel-registration&id=<?= (int) $event['id'] ?>">
                    <input type="hidden" name="_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                    <button class="button button-danger" type="submit">Cancel Registration</button>
                </form>
            </div>
            <div class="detail-grid">
                <p><strong>Organizer:</strong> <?= htmlspecialchars($event['organizer_name']) ?></p>
                <p><strong>Venue:</strong> <?= htmlspecialchars($event['location']) ?></p>
                <p><strong>Schedule:</strong> <?= htmlspecialchars(formatDateTime($event['start_datetime'])) ?></p>
                <p><strong>Registered:</strong> <?= htmlspecialchars(formatDateTime($event['registered_at'])) ?></p>
            </div>
        </article>
    <?php endforeach; ?>
</section>
