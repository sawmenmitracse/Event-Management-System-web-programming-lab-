<section class="auth-shell">
    <div class="panel form-panel">
        <span class="eyebrow">System response</span>
        <h1>Error <?= (int) ($statusCode ?? 500) ?></h1>
        <p><?= htmlspecialchars($message ?? 'An unexpected issue occurred.') ?></p>
        <a class="button button-primary" href="index.php">Return Home</a>
    </div>
</section>
