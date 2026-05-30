<section class="workspace">
    <div class="workspace-header">
        <div>
            <h1>Admin panel</h1>
            <p>Správa používateľov a úloh systému.</p>
        </div>
        <div class="action-row">
            <a href="/admin/users" class="button small">Používatelia</a>
            <a href="/admin/tasks" class="button small secondary">Všetky úlohy</a>
        </div>
    </div>

    <section class="admin-grid">
        <article class="admin-card">
            <h2>Aktuálne úlohy</h2>
            <p><?php echo (int)$taskCount; ?></p>
        </article>
        <article class="admin-card">
            <h2>Rýchly prehľad</h2>
            <p>Prejdite do sekcie používateľov alebo úloh pre detailnejšie správy.</p>
        </article>
    </section>
</section>
