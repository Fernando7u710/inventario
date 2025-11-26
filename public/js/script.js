// Script JavaScript personalizado
document.addEventListener('DOMContentLoaded', function() {
    // Validación en cliente antes de eliminar
    document.querySelectorAll('.btn-danger').forEach(btn => {
        if (btn.href.includes('delete-confirm')) {
            btn.addEventListener('click', function(e) {
                // Permitir que se redirija
            });
        }
    });

    // Máscaras y validaciones
    const cantidadInputs = document.querySelectorAll('input[name="cantidad"]');
    cantidadInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value < 0) {
                this.value = 0;
            }
        });
    });

    // Auto-dismiss alertas después de 5 segundos
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});
