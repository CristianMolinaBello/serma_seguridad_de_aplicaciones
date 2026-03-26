import './bootstrap';

const token = localStorage.getItem('token');
            fetch('/api/tasks', {
                headers: { 'Authorization': 'Bearer ' + token }
            })
            .then(r => r.json())
            .then(data => {
                const tbody = document.getElementById('taskTable');
                data.forEach(t => {
                tbody.innerHTML += `<tr>
                    <td>${t.id}</td>
                    <td>${t.title}</td>
                    <td>${t.is_done ? '✅' : '⏳'}</td>
                    <td><a href="/tasks/${t.id}/edit">Editar</a></td>
                </tr>`;
                });
            });
           