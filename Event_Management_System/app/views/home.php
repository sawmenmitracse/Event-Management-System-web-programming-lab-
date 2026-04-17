<section class="hero">
    <div>
        <span class="eyebrow">Database-driven event operations</span>
        <h1>Manage seminars, workshops, and meetings in one secure web platform.</h1>
        <p>
            EventSphere gives organizers full lifecycle control over professional events while participants enjoy
            a smooth registration experience with live capacity tracking.
        </p>
        <div class="actions">
            <a class="button button-primary" href="index.php?page=events">Browse Events</a>
            <a class="button button-secondary" href="index.php?page=register">Create Account</a>
        </div>
    </div>
    <div class="hero-panel">
        <h2>Platform Snapshot</h2>
        <div class="metric-grid">
            <article>
                <strong><?= (int) $metrics['events'] ?></strong>
                <span>Events</span>
            </article>
            <article>
                <strong><?= (int) $metrics['organizers'] ?></strong>
                <span>Organizers</span>
            </article>
            <article>
                <strong><?= (int) $metrics['participants'] ?></strong>
                <span>Participants</span>
            </article>
            <article>
                <strong><?= (int) $metrics['registrations'] ?></strong>
                <span>Registrations</span>
            </article>
        </div>
    </div>
</section>

<section class="card-grid">
    <article class="card">
        <h3>Organizer features</h3>
        <p>Create, update, close, and delete events, then monitor registrations in a dedicated dashboard.</p>
    </article>
    <article class="card">
        <h3>Participant features</h3>
        <p>Discover upcoming opportunities, register instantly, and manage existing sign-ups from one account.</p>
    </article>
    <article class="card">
        <h3>Operational quality</h3>
        <p>Role-based access control, secure password hashing, CSRF protection, and normalized MySQL storage.</p>
    </article>
</section>

<section class="section-heading">
    <div>
        <span class="eyebrow">Featured schedule</span>
        <h2>Upcoming events</h2>
    </div>
    <a class="text-link" href="index.php?page=events">View all events</a>
</section>

<section class="card-grid">
    <?php foreach ($featuredEvents as $event): ?>
        <article class="event-card">
            <span class="status status-<?= htmlspecialchars($event['status']) ?>"><?= htmlspecialchars(ucfirst($event['status'])) ?></span>
            <h3><?= htmlspecialchars($event['title']) ?></h3>
            <p><?= htmlspecialchars($event['category']) ?> · <?= htmlspecialchars($event['location']) ?></p>
            <p><?= htmlspecialchars(formatDateTime($event['start_datetime'])) ?></p>
            <p><?= (int) $event['registered_count'] ?> / <?= (int) $event['capacity'] ?> seats filled</p>
            <a class="text-link" href="index.php?page=event-view&id=<?= (int) $event['id'] ?>">Open event</a>
        </article>
    <?php endforeach; ?>
</section>
