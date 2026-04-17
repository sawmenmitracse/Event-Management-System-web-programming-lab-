<section class="auth-shell">
    <form class="panel form-panel" method="post" action="index.php?page=register">
        <input type="hidden" name="_token" value="<?= htmlspecialchars(csrfToken()) ?>">
        <span class="eyebrow">New user onboarding</span>
        <h1>Create Account</h1>
        <label>
            <span>Full name</span>
            <input type="text" name="name" required>
        </label>
        <label>
            <span>Email</span>
            <input type="email" name="email" required>
        </label>
        <label>
            <span>Password</span>
            <input type="password" name="password" minlength="8" required>
        </label>
        <label>
            <span>Role</span>
            <select name="role" required>
                <option value="participant">Participant</option>
                <option value="organizer">Organizer</option>
            </select>
        </label>
        <button class="button button-primary" type="submit">Register</button>
    </form>
</section>
