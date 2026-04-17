<?php
$event = $event ?? [];
?>
<section class="auth-shell">
    <form class="panel form-panel wide" method="post" action="<?= htmlspecialchars($formAction) ?>">
        <input type="hidden" name="_token" value="<?= htmlspecialchars(csrfToken()) ?>">
        <span class="eyebrow">Organizer control</span>
        <h1><?= htmlspecialchars($title) ?></h1>

        <div class="two-column">
            <label>
                <span>Event title</span>
                <input type="text" name="title" value="<?= htmlspecialchars((string) ($event['title'] ?? '')) ?>" required>
            </label>
            <label>
                <span>Category</span>
                <input type="text" name="category" value="<?= htmlspecialchars((string) ($event['category'] ?? '')) ?>" placeholder="Seminar, Workshop, Meeting" required>
            </label>
            <label>
                <span>Location</span>
                <input type="text" name="location" value="<?= htmlspecialchars((string) ($event['location'] ?? '')) ?>" required>
            </label>
            <label>
                <span>Capacity</span>
                <input type="number" min="1" name="capacity" value="<?= htmlspecialchars((string) ($event['capacity'] ?? '')) ?>" required>
            </label>
            <label>
                <span>Start date and time</span>
                <input type="datetime-local" name="start_datetime" value="<?= htmlspecialchars(str_replace(' ', 'T', (string) ($event['start_datetime'] ?? ''))) ?>" required>
            </label>
            <label>
                <span>End date and time</span>
                <input type="datetime-local" name="end_datetime" value="<?= htmlspecialchars(str_replace(' ', 'T', (string) ($event['end_datetime'] ?? ''))) ?>" required>
            </label>
            <label class="full-span">
                <span>Status</span>
                <select name="status" required>
                    <?php foreach (['scheduled', 'open', 'closed', 'canceled'] as $status): ?>
                        <option value="<?= $status ?>" <?= (($event['status'] ?? 'scheduled') === $status) ? 'selected' : '' ?>>
                            <?= htmlspecialchars(ucfirst($status)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="full-span">
                <span>Description</span>
                <textarea name="description" rows="6" required><?= htmlspecialchars((string) ($event['description'] ?? '')) ?></textarea>
            </label>
        </div>

        <button class="button button-primary" type="submit"><?= htmlspecialchars($submitLabel) ?></button>
    </form>
</section>
