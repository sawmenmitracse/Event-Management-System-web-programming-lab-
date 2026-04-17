<section class="auth-shell">
    <form class="panel form-panel" method="post" action="index.php?page=event-delete&id=<?= (int) $event['id'] ?>">
        <input type="hidden" name="_token" value="<?= htmlspecialchars(csrfToken()) ?>">
        <span class="eyebrow">Organizer control</span>
        <h1>Delete Event</h1>
        <p>You are about to remove <strong><?= htmlspecialchars($event['title']) ?></strong>. This also removes related registrations.</p>
        <button class="button button-danger" type="submit">Confirm Delete</button>
    </form>
</section>
