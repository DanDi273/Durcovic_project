<?php
if (!defined('APP_LAYOUT')) {
    define('APP_LAYOUT', true);
}

$authUser = $authUser ?? null;
$flash = $flash ?? [];
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartTask - <?php echo htmlspecialchars($title ?? 'Webový zoznam úloh', ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <script src="/assets/js/app.js" defer></script>
    <script src="/assets/js/ajax-tasks.js" defer></script>
</head>
<body class="dark-mode-off">
<header class="topbar">
    <div class="brand"><a href="/">SmartTask</a></div>
    <div class="toolbar">
        <button id="themeToggle" class="theme-toggle" type="button">Dark mode</button>
        <?php if ($authUser !== null): ?>
            <span class="user-badge"><?php echo htmlspecialchars($authUser['username'], ENT_QUOTES, 'UTF-8'); ?></span>
            <form method="post" action="/logout" class="inline-form"><button type="submit">Odhlásiť</button></form>
        <?php else: ?>
            <a href="/login" class="button small">Prihlásenie</a>
            <a href="/register" class="button small secondary">Registrácia</a>
        <?php endif; ?>
    </div>
</header>
<main class="page-shell">
    <?php if (!empty($flash)): ?>
        <section class="flash-container">
            <?php foreach ($flash as $key => $message): ?>
                <div class="flash flash-<?php echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
    <?php require $templatePath ?? ''; ?>
</main>
</body>
</html>
