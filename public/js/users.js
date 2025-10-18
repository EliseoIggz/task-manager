/**
 * JavaScript para gestión de usuarios con jQuery AJAX
 */

let userModal;
let isEditMode = false;

$(document).ready(function() {
    userModal = new bootstrap.Modal(document.getElementById('userModal'));
});

/**
 * Abrir modal para crear nuevo usuario
 */
function openCreateModal() {
    isEditMode = false;
    $('#userModalLabel').text('Nuevo Usuario');
    $('#userForm')[0].reset();
    $('#userId').val('');
    $('#passwordHint').show();
    $('#password').prop('required', true);
}

/**
 * Ver detalles de un usuario
 */
function viewUser(id) {
    window.location.href = `/task-manager/public/index.php?action=users_view&id=${id}`;
}

/**
 * Editar usuario
 */
function editUser(user) {
    isEditMode = true;
    $('#userModalLabel').text('Editar Usuario');
    $('#userId').val(user.id);
    $('#nombre').val(user.nombre);
    $('#apellidos').val(user.apellidos);
    $('#email').val(user.email);
    $('#password').val('');
    $('#password').prop('required', false);
    $('#passwordHint').show();
    
    userModal.show();
}

/**
 * Guardar usuario (crear o actualizar)
 */
function saveUser() {
    if (!$('#userForm')[0].checkValidity()) {
        $('#userForm')[0].reportValidity();
        return;
    }

    const formData = {
        id: $('#userId').val(),
        nombre: $('#nombre').val(),
        apellidos: $('#apellidos').val(),
        email: $('#email').val(),
        password: $('#password').val()
    };

    const action = isEditMode ? 'users_update' : 'users_create';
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
                userModal.hide();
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
 * Eliminar usuario
 */
function deleteUser(id, nombre) {
    if (!confirm(`¿Está seguro de eliminar al usuario "${nombre}"?`)) {
        return;
    }

    $.ajax({
        url: '/task-manager/public/index.php?action=users_delete',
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
            let errorMsg = 'Error al eliminar el usuario';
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

