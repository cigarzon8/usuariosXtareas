<?php
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');
require_once './database.php';
require_once './Services/curl.php';

$urlA = "http://openatlas.lndo.site/api/usuarios_list.php";
$responseA = getUsuarioslis($urlA);
$Usuarios_List = isset($responseA['data']) ? $responseA['data'] : [];



?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Usuarios </title>
<link rel="stylesheet" href="/bootstrap-5.3.2-dist/css/bootstrap.min.css">
</head>
<script src="/bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>

<body class="bg-light">

<div class="container py-4">

    <div class="mb-4">
        <h1 class="fw-bold">Usuarios</h1>
        <p class="text-muted">Listado de usuarios y sus tareas</p>
    </div>

    <div class="card">
        <div class="card-header fw-semibold d-flex align-items-center">
    <span>Usuarios</span>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($Usuarios_List as $Usuario): ?>
                        <tr>
                            <td><?= htmlspecialchars($Usuario['usuario_id']); ?></td>
                            <td><?= htmlspecialchars($Usuario['nombre_usuario']); ?></td>
                            <td><?= htmlspecialchars($Usuario['Correo']); ?></td>
                        <td>
                            <button 
                                type="button" 
                                class="btn btn-sm btn-primary" 
                                data-bs-toggle="modal" 
                                data-bs-target="#tareasModal" 
                                data-usuario-id="<?= $Usuario['usuario_id']; ?>"
                                onclick="cargarTareas(<?= $Usuario['usuario_id']; ?>)"
                            >
                                Ver Tareas de usuario
                            </button>
                            <div class="modal fade" id="tareasModal" tabindex="-1" aria-labelledby="tareasModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="tareasModalLabel">Tareas del usuario</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                    </div>
                                    <div class="modal-body" id="tareasModalBody">
                                        <p>Cargando...</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<script>
function cargarTareas(usuarioId,nombreUsuario = '') {
    const modalBody = document.getElementById("tareasModalBody");
    const modalTitle = document.getElementById("tareasModalLabel");



    // Mensaje de carga
    modalBody.innerHTML = '<p>Cargando...</p>';

    // Llamada a la API
    fetch(`http://openatlas.lndo.site/api/usuarios.php?usuario_id=${usuarioId}`)
        .then(response => {
            if (!response.ok) throw new Error("Error al obtener datos");
            return response.json();
        })
.then(data => {
            if (data && data.data && data.data.length > 0) {
                // Obtener el nombre del usuario de la primera tarea
                const nombreUsuario = data.data[0].nombre_usuario || "Usuario";

                modalTitle.textContent = `Tareas de ${nombreUsuario}`;

                // Construir tabla
                let html = `
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Proyecto</th>
                                <th>Tarea</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                `;

                data.data.forEach(tarea => {
                    html += `
                        <tr>
                            <td>${tarea.nombre_proyecto}</td>
                            <td>${tarea.tareas_nombre}</td>
                            <td>${tarea.valor}</td>
                        </tr>
                    `;
                });

                html += `
                        </tbody>
                    </table>
                `;

                modalBody.innerHTML = html;

            } else {
                modalTitle.textContent = "Tareas del usuario";
                modalBody.innerHTML = "<p>Este usuario no tiene tareas asignadas.</p>";
            }
        })
        .catch(err => {
            modalBody.innerHTML = `<p class="text-danger">Error al cargar tareas: ${err.message}</p>`;
        });
}
</script>





</body>
</html>
