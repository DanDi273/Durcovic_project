<section class="workspace">
    <div class="workspace-header">
        <div>
            <h1><?php echo isset($task) ? 'Upraviť úlohu' : 'Nová úloha'; ?></h1>
            <p>Vytvorte alebo upravte záznam s deadline, prioritou a stavom.</p>
        </div>
    </div>

    <?php $errors = $flash['errors'] ?? []; ?>
    <?php if (!empty($errors)): ?>
        <div class="form-errors">
            <?php foreach ($errors as $message): ?>
                <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?php echo $action; ?>" class="task-form">
        <?php if (isset($task)): ?>
            <input type="hidden" name="id" value="<?php echo $task->id; ?>">
        <?php endif; ?>
        <label>
            Názov úlohy
            <input type="text" name="title" required value="<?php echo isset($task) ? htmlspecialchars($task->title, ENT_QUOTES, 'UTF-8') : ''; ?>">
        </label>
        <label>
            Popis
            <textarea name="description" rows="4"><?php echo isset($task) ? htmlspecialchars($task->description ?? '', ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
        </label>
        <label>
            Priorita
            <select name="priority">
                <?php foreach (['low' => 'Nízka', 'medium' => 'Stredná', 'high' => 'Vysoká'] as $value => $label): ?>
                    <option value="<?php echo $value; ?>"<?php echo (isset($task) ? $task->priority : 'medium') === $value ? ' selected' : ''; ?>><?php echo $label; ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Deadline
            <input type="date" name="deadline" value="<?php echo isset($task) ? htmlspecialchars($task->deadline ?? '', ENT_QUOTES, 'UTF-8') : ''; ?>">
        </label>
        <?php if (isset($task)): ?>
            <label>
                Stav
                <select name="status">
                    <option value="todo"<?php echo $task->status === 'todo' ? ' selected' : ''; ?>>Nedokončené</option>
                    <option value="done"<?php echo $task->status === 'done' ? ' selected' : ''; ?>>Dokončené</option>
                </select>
            </label>
        <?php endif; ?>
        <div class="form-actions">
            <button type="submit" class="button"><?php echo isset($task) ? 'Upraviť úlohu' : 'Pridať úlohu'; ?></button>
            <a class="button secondary" href="/tasks">Späť na zoznam</a>
        </div>
    </form>
</section>
