/**
 * Sistema de notificaciones Toast para Bootstrap 5
 * Muestra mensajes elegantes en la esquina superior derecha
 */

/**
 * Muestra un toast con el mensaje y tipo especificado
 * @param {string} message - Mensaje a mostrar
 * @param {string} type - Tipo de toast: 'success', 'error', 'warning', 'info'
 * @param {number} duration - Duración en ms (por defecto 4000)
 */
function showToast(message, type = 'info', duration = 4000) {
    // Configuración de colores e iconos según el tipo
    const config = {
        success: {
            bgClass: 'bg-success',
            icon: 'bi-check-circle-fill',
            title: 'Éxito'
        },
        error: {
            bgClass: 'bg-danger',
            icon: 'bi-x-circle-fill',
            title: 'Error'
        },
        warning: {
            bgClass: 'bg-warning',
            icon: 'bi-exclamation-triangle-fill',
            title: 'Advertencia'
        },
        info: {
            bgClass: 'bg-info',
            icon: 'bi-info-circle-fill',
            title: 'Información'
        }
    };

    const settings = config[type] || config.info;
    
    // Generar ID único para el toast
    const toastId = 'toast-' + Date.now();
    
    // Crear el elemento toast
    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-white ${settings.bgClass} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi ${settings.icon} me-2"></i>
                    <strong>${settings.title}:</strong> ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    // Obtener o crear el contenedor de toasts
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
    }
    
    // Añadir el toast al contenedor
    container.insertAdjacentHTML('beforeend', toastHTML);
    
    // Obtener el elemento del toast
    const toastElement = document.getElementById(toastId);
    
    // Inicializar y mostrar el toast usando Bootstrap
    const toast = new bootstrap.Toast(toastElement, {
        autohide: true,
        delay: duration
    });
    
    toast.show();
    
    // Eliminar el toast del DOM después de que se oculte
    toastElement.addEventListener('hidden.bs.toast', function() {
        toastElement.remove();
    });
}

/**
 * Alias para mostrar toast de éxito
 */
function showSuccess(message, duration) {
    showToast(message, 'success', duration);
}

/**
 * Alias para mostrar toast de error
 */
function showError(message, duration) {
    showToast(message, 'error', duration);
}

/**
 * Alias para mostrar toast de advertencia
 */
function showWarning(message, duration) {
    showToast(message, 'warning', duration);
}

/**
 * Alias para mostrar toast de información
 */
function showInfo(message, duration) {
    showToast(message, 'info', duration);
}


