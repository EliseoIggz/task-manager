/**
 * JavaScript para gestión de tareas con jQuery AJAX
 */

let taskModal;
let isEditMode = false;

$(document).ready(function() {
    taskModal = new bootstrap.Modal(document.getElementById('taskModal'));
});

/**
 * Abrir modal para crear nueva tarea
 */
function openCreateModal() {
    isEditMode = false;
    $('#taskModalLabel').text('Nueva Tarea');
    $('#taskForm')[0].reset();
    $('#taskId').val('');
    $('#completada').prop('checked', false);
}

/**
 * Ver detalles de una tarea
 */
function viewTask(id) {
    window.location.href = `/task-manager/public/index.php?action=tasks_view&id=${id}`;
}

/**
 * Editar tarea
 */
function editTask(task) {
    isEditMode = true;
    $('#taskModalLabel').text('Editar Tarea');
    $('#taskId').val(task.id);
    $('#taskNombre').val(task.nombre);
    $('#user_id').val(task.user_id);
    $('#descripcion').val(task.descripcion);
    
    // Convertir fechas de MySQL a formato datetime-local
    const fechaInicio = task.fecha_inicio.replace(' ', 'T');
    const fechaFin = task.fecha_fin.replace(' ', 'T');
    $('#fecha_inicio').val(fechaInicio);
    $('#fecha_fin').val(fechaFin);
    
    $('#completada').prop('checked', task.completada == 1);
    
    taskModal.show();
}

/**
 * Guardar tarea (crear o actualizar)
 */
function saveTask() {
    if (!$('#taskForm')[0].checkValidity()) {
        $('#taskForm')[0].reportValidity();
        return;
    }

    // Convertir fechas de datetime-local a formato MySQL
    const fechaInicio = $('#fecha_inicio').val().replace('T', ' ') + ':00';
    const fechaFin = $('#fecha_fin').val().replace('T', ' ') + ':00';

    const formData = {
        id: $('#taskId').val(),
        user_id: $('#user_id').val(),
        nombre: $('#taskNombre').val(),
        descripcion: $('#descripcion').val(),
        fecha_inicio: fechaInicio,
        fecha_fin: fechaFin,
        completada: $('#completada').is(':checked') ? 1 : 0
    };

    const action = isEditMode ? 'tasks_update' : 'tasks_create';
    const url = `/task-manager/public/index.php?action=${action}`;

    $.ajax({
        url: url,
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify(formData),
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showToast(response.message, 'success');
                taskModal.hide();
                setTimeout(() => location.reload(), 3000);
            } else {
                showToast(response.message || 'Error desconocido', 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error completo:', xhr.responseText);
            let errorMsg = 'Error al procesar la solicitud';
            try {
                const response = JSON.parse(xhr.responseText);
                errorMsg = response.message || errorMsg;
            } catch (e) {
                errorMsg += ': ' + xhr.responseText.substring(0, 100);
            }
            showToast(errorMsg, 'error');
        }
    });
}

/**
 * Eliminar tarea
 */
function deleteTask(id, nombre) {
    if (!confirm(`¿Está seguro de eliminar la tarea "${nombre}"?`)) {
        return;
    }

    $.ajax({
        url: '/task-manager/public/index.php?action=tasks_delete',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ id: id }),
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showToast(response.message, 'success');
                setTimeout(() => location.reload(), 3000);
            } else {
                showToast(response.message || 'Error desconocido', 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error completo:', xhr.responseText);
            let errorMsg = 'Error al eliminar la tarea';
            try {
                const response = JSON.parse(xhr.responseText);
                errorMsg = response.message || errorMsg;
            } catch (e) {
                errorMsg += ': ' + xhr.responseText.substring(0, 100);
            }
            showToast(errorMsg, 'error');
        }
    });
}

