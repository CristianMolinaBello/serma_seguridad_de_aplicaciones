<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>

            @extends('layouts.app')
            @section('content')
            <h2>Mis tareas</h2>
            <a href="/tasks/create" class="btn btn-success mb-3">
            Nueva tarea</a>
            <table class="table">
            <thead><tr>
                <th>ID</th><th>Título</th>
                <th>Estado</th><th>Acciones</th>
            </tr></thead>
            <tbody id="taskTable">
                <!-- JS llena esta tabla con fetch() -->
            </tbody>
            </table>
            <script>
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
            </script>
            @endsection

        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
