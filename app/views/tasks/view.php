<?php 
$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Tarea - Sistema de Gestión de Tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/task-manager/public/css/style.css">
</head>
<body>
    <?php include '../app/views/layouts/navbar.php'; ?>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1><i class="bi bi-card-text"></i> Detalles de la Tarea</h1>
                    <a href="/task-manager/public/index.php?action=tasks" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <table class="table">
                            <tr>
                                <th width="200">ID:</th>
                                <td><?php echo $task['id']; ?></td>
                            </tr>
                            <tr>
                                <th>Nombre:</th>
                                <td><?php echo htmlspecialchars($task['nombre']); ?></td>
                            </tr>
                            <tr>
                                <th>Descripción:</th>
                                <td><?php echo htmlspecialchars($task['descripcion']); ?></td>
                            </tr>
                            <tr>
                                <th>Usuario Asignado:</th>
                                <td>
                                    <?php echo htmlspecialchars($task['usuario_nombre'] . ' ' . $task['usuario_apellidos']); ?>
                                    <br><small class="text-muted"><?php echo htmlspecialchars($task['usuario_email']); ?></small>
                                </td>
                            </tr>
                            <tr>
                                <th>Fecha de Inicio:</th>
                                <td><?php echo date('d/m/Y H:i:s', strtotime($task['fecha_inicio'])); ?></td>
                            </tr>
                            <tr>
                                <th>Fecha de Fin:</th>
                                <td><?php echo date('d/m/Y H:i:s', strtotime($task['fecha_fin'])); ?></td>
                            </tr>
                            <tr>
                                <th>Estado:</th>
                                <td>
                                    <?php if ($task['completada']): ?>
                                        <span class="badge bg-success">Completada</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Pendiente</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Fecha de Creación:</th>
                                <td><?php echo date('d/m/Y H:i:s', strtotime($task['created_at'])); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

