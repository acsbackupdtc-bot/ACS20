<?php
/**
 * ARQUIVO: frmCliFor.php
 * VISÃO: Formulário de Cadastro e Listagem de Cliente/Fornecedor
 */
 $entidade = 'clifor';
?>

<!-- 🔹 Barra de ações global (sempre no topo) -->
<?php require __DIR__ . '/templates/ComponenteActions.php'; ?>

<!-- Navegação de Abas (Bootstrap 5) -->
<ul class="nav nav-tabs" id="cliforTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button 
            class="nav-link" 
            id="cadastro-clifor-tab" 
            data-bs-toggle="tab" 
            data-bs-target="#cadastro-clifor" 
            type="button" 
            role="tab" 
            aria-controls="cadastro-clifor" 
            aria-selected="false"
            aria-label="Aba de Cadastro">
            <i class="fa-solid fa-pen-to-square"></i> Cadastro
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button 
            class="nav-link active" 
            id="listagem-clifor-tab" 
            data-bs-toggle="tab" 
            data-bs-target="#listagem-clifor" 
            type="button" 
            role="tab" 
            aria-controls="listagem-clifor" 
            aria-selected="true"
            aria-label="Aba de Listagem">
            <i class="fa-solid fa-list"></i> Listagem
        </button>
    </li>
</ul>

<div class="tab-content border border-top-0 p-3" id="cliforTabsContent">
    <!-- ABA DE CADASTRO -->
    <div class="tab-pane fade" id="cadastro-clifor" role="tabpanel" aria-labelledby="cadastro-clifor-tab">
        <?= $formulario->render(); ?>
    </div>

    <!-- ABA DE LISTAGEM -->
    <div class="tab-pane fade show active" id="listagem-clifor" role="tabpanel" aria-labelledby="listagem-clifor-tab">
        <?= $listagem->render(); ?>
        <script>
            window.clifor = <?= json_encode(
                $listagem->getDados(),
                JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
            ); ?>;
        </script>
    </div>
</div>

<!-- Modais -->
<div class="modal fade" id="erp-fulltext-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm"> <!-- 👈 mais enxuto -->
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="erp-fulltext-title" class="modal-title"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body" id="erp-fulltext-body"></div>
    </div>
  </div>
</div>
<div class="modal fade" id="customConfirmModal" tabindex="-1" aria-hidden="true"></div>

<!-- Bibliotecas externas -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Utilitários globais -->
<script src="/js/utils.js"></script>

<!-- Componentes genéricos (devem vir antes dos específicos) -->
<script src="/js/componenteListagem.js"></script>

<!-- Scripts específicos da entidade (dependem dos genéricos) -->
<script src="/js/frmCliFor.js"></script>