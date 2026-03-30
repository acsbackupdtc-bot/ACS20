<!-- Modal de confirmação (exclusão) -->
<div class="modal fade" id="erp-confirm-modal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered"><!-- 👈 retangular -->
    <div class="modal-content erp-modal">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Confirmação de Exclusão</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <p id="erp-confirm-message">Deseja realmente excluir o registro #123?</p>
        <p class="erp-warning-text">Esta ação não poderá ser desfeita.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger" id="erp-confirm-ok">
          <i class="fa fa-trash"></i> Excluir
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de sucesso (salvar) -->
<div class="modal fade" id="erp-success-modal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered"><!-- 👈 retangular -->
    <div class="modal-content erp-modal">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Sucesso</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <p id="erp-success-message">Registro salvo com sucesso!</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">
          <i class="fa fa-check"></i> Ok
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de erro/alerta (falha ao salvar) -->
<div class="modal fade" id="erp-error-modal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered"><!-- 👈 retangular -->
    <div class="modal-content erp-modal">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">Atenção</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <!-- Mensagem principal -->
        <p id="erp-error-message">Não foi possível salvar o registros.</p>
        <!-- Motivo detalhado -->
        <p id="erp-error-detail" class="erp-warning-text">Motivo: erro de validação no campo Nome.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">
          <i class="fa fa-exclamation-triangle"></i> Ok
        </button>
      </div>
    </div>
  </div>
</div>