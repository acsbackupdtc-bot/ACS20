<?php
/**
 * ComponenteActions.php
 * Barra de ações global reutilizável
 * 
 * @param string $entidade Nome da entidade (ex: 'banco', 'clifor', 'sistema')
 */
$entidade = $entidade ?? 'banco'; // Valor padrão se não for passado
?>
<div class="erp-actions-bar">
    <!-- Ações principais -->
    <button class="erp-btn erp-btn-primary" id="btn-add-<?= $entidade ?>">
        <i class="fa-solid fa-plus"></i> Adicionar
    </button>
    <button class="erp-btn erp-btn-success" id="btn-edit-<?= $entidade ?>">
        <i class="fa-solid fa-pen-to-square"></i> Alterar
    </button>
    <button class="erp-btn erp-btn-primary" id="btn-save-<?= $entidade ?>" disabled>
        <i class="fa-solid fa-check"></i> Salvar
    </button>
    <button class="erp-btn erp-btn-outline" id="btn-delete-<?= $entidade ?>">
        <i class="fa-solid fa-trash"></i> Excluir
    </button>
    <button class="erp-btn erp-btn-outline" id="btn-cancel-<?= $entidade ?>" disabled>
        <i class="fa-solid fa-xmark"></i> Cancelar
    </button>
    <button class="erp-btn erp-btn-outline" id="btn-reload-<?= $entidade ?>">
        <i class="fa-solid fa-rotate"></i> Reload
    </button>

    <!-- Dropdown de opções extras -->
    <div class="erp-dropdown">
        <button class="erp-btn erp-btn-outline erp-dropdown-toggle">
            <i class="fa-solid fa-ellipsis"></i> Mais opções
        </button>
        <div class="erp-dropdown-menu">
            <button class="erp-dropdown-item" id="btn-export-<?= $entidade ?>">
                <i class="fa-solid fa-file-export"></i> Exportar
            </button>
            <button class="erp-dropdown-item" id="btn-import-<?= $entidade ?>">
                <i class="fa-solid fa-file-import"></i> Importar
            </button>
            <button class="erp-dropdown-item" id="btn-print-<?= $entidade ?>">
                <i class="fa-solid fa-print"></i> Imprimir
            </button>
        </div>
    </div>
</div>