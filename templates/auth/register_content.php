<section class="auth-card">
    <h1>Registrácia</h1>
    <?php $errors = $flash['errors'] ?? []; ?>
    <?php if (!empty($errors)): ?>
        <div class="form-errors">
            <?php foreach ($errors as $message): ?>
                <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="post" action="/register" class="auth-form">
        <label>
            Používateľské meno
            <input type="text" name="username" required>
        </label>
        <label>
            E-mail
            <input type="email" name="email" required>
        </label>
        <label>
            Heslo
            <input type="password" name="password" required minlength="8">
        </label>
        <label>
            Potvrďte heslo
            <input type="password" name="password_confirm" required minlength="8">
        </label>
        <button type="submit" class="button">Registrovať</button>
        <p>Už máte účet? <a href="/login">Prihláste sa</a></p>
    </form>
</section>
