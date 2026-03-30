/**
 * Exibe um alerta visual (Bootstrap) no container de alertas
 * @param {string} mensagem - Texto do alerta
 * @param {string} tipo - Tipo do alerta (success, danger, warning, info)
 */
function mostrarAlerta(mensagem, tipo = 'info') {
  const container = document.getElementById('erp-alert-container');
  if (!container) return;

  const alert = document.createElement('div');
  alert.className = `alert alert-${tipo} alert-dismissible fade show`;
  alert.role = 'alert';
  alert.innerHTML = `
    ${mensagem}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  `;

  container.appendChild(alert);

  // Remove automaticamente após 4 segundos
  setTimeout(() => {
    alert.classList.remove('show');
    alert.classList.add('fade');
    setTimeout(() => alert.remove(), 500);
  }, 4000);
}