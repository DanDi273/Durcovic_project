<section class="workspace">
    <div class="workspace-header">
        <div>
            <h1>Správa úloh</h1>
            <p>Filtrovanie, vyhľadávanie a dynamický zoznam úloh.</p>
        </div>
        <div class="action-row">
            <a class="button" href="/tasks/create">Nová úloha</a>
        </div>
    </div>

    <section class="filters">
        <form id="taskFilters" class="filter-form" action="/tasks" method="get">
            <label>
                Stav
                <select name="status">
                    <option value="">Všetky</option>
                    <option value="todo"<?php echo ($filters['status'] ?? '') === 'todo' ? ' selected' : ''; ?>>Nedokončené</option>
                    <option value="done"<?php echo ($filters['status'] ?? '') === 'done' ? ' selected' : ''; ?>>Dokončené</option>
                </select>
            </label>
            <label>
                Priorita
                <select name="priority">
                    <option value="">Všetky</option>
                    <option value="low"<?php echo ($filters['priority'] ?? '') === 'low' ? ' selected' : ''; ?>>Nízka</option>
                    <option value="medium"<?php echo ($filters['priority'] ?? '') === 'medium' ? ' selected' : ''; ?>>Stredná</option>
                    <option value="high"<?php echo ($filters['priority'] ?? '') === 'high' ? ' selected' : ''; ?>>Vysoká</option>
                </select>
            </label>
            <label>
                Hľadať
                <input type="search" name="search" id="taskSearch" placeholder="Hľadať úlohy" value="<?php echo htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </label>
            <button type="submit" class="button small">Filtrovať</button>
        </form>
    </section>

    <section id="taskBoard" class="task-board">
        <?php if (empty($tasks)): ?>
            <div class="empty-state">
                <h2>Žiadne úlohy</h2>
                <p>Pridajte prvú úlohu alebo upravte filtre.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($tasks as $task): ?>
            <article class="task-card <?php echo $task->status === 'done' ? 'task-done' : ''; ?>">
                <div class="task-card-header">
                    <span class="task-badge <?php echo $task->priority; ?>"><?php echo ucfirst($task->priority); ?></span>
                    <span class="task-status"><?php echo $task->status === 'done' ? 'Dokončené' : 'Nedokončené'; ?></span>
                </div>
                <h2><?php echo htmlspecialchars($task->title, ENT_QUOTES, 'UTF-8'); ?></h2>
                <?php if ($task->deadline !== null): ?>
                    <p class="task-deadline">Deadline: <?php echo htmlspecialchars($task->deadline, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>
                <p><?php echo nl2br(htmlspecialchars($task->description ?? '', ENT_QUOTES, 'UTF-8')); ?></p>
                <div class="task-actions">
                    <form method="post" action="/tasks/toggle" class="inline-form">
                        <input type="hidden" name="id" value="<?php echo $task->id; ?>">
                        <button class="button small secondary" type="submit"><?php echo $task->status === 'done' ? 'Označiť ako nedokončené' : 'Označiť ako dokončené'; ?></button>
                    </form>
                    <a class="button small" href="/tasks/edit?id=<?php echo $task->id; ?>">Upraviť</a>
                    <form method="post" action="/tasks/delete" class="inline-form">
                        <input type="hidden" name="id" value="<?php echo $task->id; ?>">
                        <button class="button small danger" type="submit">Vymazať</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</section>
