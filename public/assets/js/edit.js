const id    = { $id };  // compact('id') del controller
            const token = localStorage.getItem('token');
            // Precargar datos actuales
            fetch(`/api/tasks/${id}`, {
                headers: { 'Authorization': 'Bearer ' + token }
            }).then(r => r.json()).then(d => {
                document.getElementById('title').value   = d.title;
                document.getElementById('is_done').checked = d.is_done;
            });
            // Submit → PUT /api/tasks/{id}
            document.getElementById('editForm').addEventListener('submit', async e => {
                e.preventDefault();
                await fetch(`/api/tasks/${id}`, {
                method: 'PUT',
                headers: { 'Authorization': 'Bearer ' + token,
                            'Content-Type': 'application/json' },
                body: JSON.stringify({ title: document.getElementById('title').value,
                                        is_done: document.getElementById('is_done').checked }),
                });
                window.location = '/tasks';
            });