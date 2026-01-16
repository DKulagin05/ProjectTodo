document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('taskForm');
  const input = document.getElementById('taskInput');
  const list = document.getElementById('taskList');

  // Добавление новой задачи
  form.addEventListener('submit', e => {
    e.preventDefault();
    const taskText = input.value.trim();
    if (!taskText) return;

    fetch('tasks.php', {
      method: 'POST',
      body: JSON.stringify({ task: taskText })
    })
    .then(res => res.json())
    .then(data => {
      // Создаём новый элемент списка
      const li = document.createElement('li');
      li.dataset.id = data.id;
      li.innerHTML = `
        <span>${taskText}</span>
        <div class="checkboxes">
        <button class="toggle">✔</button>
        <button class="delete">✖</button>
        </div>
      `;
      list.prepend(li); // добавляем наверх списка
      input.value = ''; // очищаем поле
      input.focus();
    })
    .catch(err => console.error(err));
  });

  // Делегирование событий для кнопок toggle и delete
  list.addEventListener('click', e => {
    const li = e.target.closest('li');
    if (!li) return;
    const id = li.dataset.id;

    // Удаление задачи
    if (e.target.classList.contains('delete')) {
      fetch('tasks.php', {
        method: 'DELETE',
        body: `id=${id}`
      })
      .then(res => res.json())
      .then(() => li.remove())
      .catch(err => console.error(err));
    }

    // Переключение статуса (выполнена/не выполнена)
    if (e.target.classList.contains('toggle')) {
      const isCompleted = li.classList.contains('done') ? 0 : 1;
      fetch('tasks.php', {
        method: 'PUT',
        body: `id=${id}&completed=${isCompleted}`
      })
      .then(res => res.json())
      .then(() => li.classList.toggle('done'))
      .catch(err => console.error(err));
    }
  });
});