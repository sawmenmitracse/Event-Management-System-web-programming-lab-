<section class="auth-shell">
    <form class="panel form-panel" method="post" action="index.php?page=login">
        <input type="hidden" name="_token" value="<?= htmlspecialchars(csrfToken()) ?>">
        <span class="eyebrow">Access account</span>
        <h1>Login</h1>
        <label>
            <span>Email</span>
            <input type="email" name="email" required>
        </label>
        <label>
            <span>Password</span>
            <input type="password" name="password" required>
        </label>
        <button class="button button-primary" type="submit">Sign In</button>
    </form>
</section>
