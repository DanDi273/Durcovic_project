<section class="auth-card">
    <h1>Prihlásenie</h1>
    <?php $errors = $flash['errors'] ?? []; ?>
    <?php if (!empty($errors)): ?>
        <div class="form-errors">
            <?php foreach ($errors as $field => $message): ?>
                <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="post" action="/login" class="auth-form">
        <label>
            E-mail
            <input type="email" name="email" required>
        </label>
        <label>
            Heslo
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="button">Prihlásiť sa</button>
        <p>Nemáte účet? <a href="/register">Zaregistrujte sa</a></p>
    </form>
</section>
