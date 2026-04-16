// Auto-dismiss flash messages after 3 seconds
document.addEventListener('DOMContentLoaded', function () {
  // Esperar 3 segundos antes de ocultar los mensajes flash
  setTimeout(function () {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
      // Añadir transición de opacidad para un fade out suave
      alert.style.transition = 'opacity 0.3s ease-out';
      alert.style.opacity = '0';

      // Después de la transición, eliminar el elemento
      setTimeout(function () {
        if (alert.parentNode) {
          alert.parentNode.removeChild(alert);
        }
      }, 300); // Coincidir con la duración de la transición
    });
  }, 2000);
});