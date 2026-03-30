<?php
// app/views/frmSistema.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Caminho absoluto para garantir que encontra
$caminhoBase = __DIR__;

require_once $caminhoBase . '/templates/ComponenteFormularioSistema.php';
require_once $caminhoBase . '/templates/ComponenteSetup.php';
require_once $caminhoBase . '/templates/ComponenteListagem.php';
echo "<!-- DEBUG: Componentes incluídos com sucesso -->";
?>
<!-- CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="/css/forms.css">
<link rel="stylesheet" href="/css/erp-listagem.css">
<link rel="stylesheet" href="/css/erp-formulario.css">

<div class="container-fluid px-0">
    <div class="row no-gutters mx-0">
        <div class="col-12">
            <div class="content-wrapper p-3">
                <!-- Sistema de Abas -->
                <ul class="nav nav-tabs" id="sistemaTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="cadastro-tab" data-toggle="tab" href="#cadastro" role="tab">
                            <i class="fas fa-edit"></i> Cadastro
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" id="listagem-tab" data-toggle="tab" href="#listagem" role="tab">
                            <i class="fas fa-list"></i> Listagem
                        </a>
                    </li>
                </ul>
                
                <div class="tab-content" id="sistemaTabsContent">
                    <!-- ABA CADASTRO -->
                    <div class="tab-pane fade show active" id="cadastro" role="tabpanel">
                        <?php
                        // CORREÇÃO: Use a variável $formulario que já foi criada no Controller
                        if (isset($formulario)) {
                            echo $formulario->render();
                        } else {
                            echo "<div class='alert alert-warning'>Formulário não carregado</div>";
                        }
                        ?>
                    </div>

                    <!-- ABA LISTAGEM -->
                    <div class="tab-pane fade" id="listagem" role="tabpanel">
                        <?php
                        // CORREÇÃO: Use a variável $listagem que já foi criada no Controller
                        if (isset($listagem)) {
                            echo $listagem->render();
                        } else {
                            echo "<div class='alert alert-warning'>Listagem não carregada</div>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
console.log('✅ frmSistema com componentes carregado');

$(document).ready(function() {
    // Navegação entre abas
    $('.btn-novo').on('click', function() {
        $('#cadastro-tab').tab('show');
    });
    
    $('.btn-cancelar').on('click', function() {
        $('#listagem-tab').tab('show');
        $('#form-sistema')[0].reset();
    });
    
    // 🔥 CORREÇÃO: JavaScript para seleção de linhas (atualizado para 'sistema')
    function initTableSelection() {
        const entidade = 'sistema'; // MUDOU DE 'banco' PARA 'sistema'
        
        // Selecionar/Deselecionar todos
        $(`#selectAll-${entidade}`).on('change', function() {
            const isChecked = $(this).is(':checked');
            $(`.row-checkbox`).prop('checked', isChecked);
            updateSelectionBar();
        });
        
        // Atualizar barra de seleção
        function updateSelectionBar() {
            const selectedCount = $(`.row-checkbox:checked`).length;
            const selectionBar = $(`#selectionBar-${entidade}`);
            const selectedCountSpan = $(`#selectedCount-${entidade}`);
            
            selectedCountSpan.text(selectedCount);
            
            if (selectedCount > 0) {
                selectionBar.show();
            } else {
                selectionBar.hide();
            }
            
            // Atualizar "Selecionar todos"
            const totalRows = $(`.row-checkbox`).length;
            $(`#selectAll-${entidade}`).prop('checked', selectedCount === totalRows && totalRows > 0);
        }
        
        // Evento para checkboxes individuais
        $(`.row-checkbox`).on('change', updateSelectionBar);
        
        // Limpar seleção
        $(`#btnClearSelection-${entidade}`).on('click', function() {
            $(`.row-checkbox`).prop('checked', false);
            updateSelectionBar();
        });
        
        // Excluir seleção
        $(`#btnDeleteSelected-${entidade}`).on('click', function() {
            const selectedIds = [];
            $(`.row-checkbox:checked`).each(function() {
                selectedIds.push($(this).closest('tr').data('id'));
            });
            
            if (selectedIds.length > 0) {
                if (confirm(`Deseja excluir ${selectedIds.length} item(ns) selecionado(s)?`)) {
                    alert(`Itens ${selectedIds.join(', ')} seriam excluídos!`);
                    // Aqui você faria a chamada AJAX para excluir
                }
            }
        });
        
        // Seleção ao clicar na linha
        $('.table-row').on('click', function(e) {
            if (!$(e.target).closest('input, button, a').length) {
                const checkbox = $(this).find('.row-checkbox');
                checkbox.prop('checked', !checkbox.prop('checked'));
                updateSelectionBar();
            }
        });
    }
    
    // Inicializar quando a aba listagem for mostrada
    $('#listagem-tab').on('shown.bs.tab', initTableSelection);
});
</script>