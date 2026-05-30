document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('#taskSearch');
    const filters = document.querySelector('#taskFilters');
    const taskBoard = document.querySelector('#taskBoard');

    if (!searchInput || !filters || !taskBoard) {
        return;
    }

    const fetchTasks = async (params) => {
        const query = new URLSearchParams(params);
        const response = await fetch(`/tasks/search?${query.toString()}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });

        if (!response.ok) {
            return;
        }

        const result = await response.json();
        taskBoard.innerHTML = renderTasks(result.tasks);
    };

    const renderTasks = (tasks) => {
        if (tasks.length === 0) {
            return `<div class="empty-state"><h2>Žiadne úlohy</h2><p>Skúste upraviť filtre alebo vyhľadávanie.</p></div>`;
        }

        return tasks.map(task => {
            const statusText = task.status === 'done' ? 'Dokončené' : 'Nedokončené';
            const doneClass = task.status === 'done' ? 'task-done' : '';
            const description = task.description ? `<p>${escapeHtml(task.description)}</p>` : '';
            const deadline = task.deadline ? `<p class="task-deadline">Deadline: ${escapeHtml(task.deadline)}</p>` : '';
            return `
                <article class="task-card ${doneClass}">
                    <div class="task-card-header">
                        <span class="task-badge ${escapeHtml(task.priority)}">${escapeHtml(task.priority)}</span>
                        <span class="task-status">${statusText}</span>
                    </div>
                    <h2>${escapeHtml(task.title)}</h2>
                    ${deadline}
                    ${description}
                    <div class="task-actions">
                        <form method="post" action="/tasks/toggle" class="inline-form">
                            <input type="hidden" name="id" value="${task.id}">
                            <button class="button small secondary" type="submit">Zmeniť stav</button>
                        </form>
                        <a class="button small" href="/tasks/edit?id=${task.id}">Upraviť</a>
                        <form method="post" action="/tasks/delete" class="inline-form">
                            <input type="hidden" name="id" value="${task.id}">
                            <button class="button small danger" type="submit">Vymazať</button>
                        </form>
                    </div>
                </article>`;
        }).join('');
    };

    const escapeHtml = (value) => {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    };

    filters.addEventListener('submit', (event) => {
        event.preventDefault();
        const formData = new FormData(filters);
        const params = Object.fromEntries(formData.entries());
        fetchTasks(params);
    });

    searchInput.addEventListener('input', () => {
        const formData = new FormData(filters);
        const params = Object.fromEntries(formData.entries());
        fetchTasks(params);
    });
});
