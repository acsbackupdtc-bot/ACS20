<?php
// app/views/templates/ComponenteListagem.php

class ComponenteSetup {
    protected $entidade;
    protected $colunas;
	protected $dados;
	protected $mapaCampos;
    
    public function __construct($entidade, $colunas = [], $dados = [], $mapaCampos = []) {
        // CORREÇÃO: Remove o array_merge problemático
        $this->entidade = $entidade;
        $this->colunas = $colunas;
		$this->dados = $dados;
		$this->mapaCampos = $mapaCampos;
		
    }
    
	public function render() {
        // prefix seguro para ids
        $entidadeEsc = $this->sanitizePrefix($this->entidade);

        return "
        <div class='erp-listagem-container' data-entidade='{$entidadeEsc}'>
            <!-- CABEÇALHO ERP -->
            <div class='erp-listagem-header'>
                <h2 class='erp-listagem-title'>
                    <i class='fas fa-university'></i>
                    Cadastro de Bancos
                </h2>
            </div>

            <!-- BARRA DE FERRAMENTAS ERP -->
            <div class='erp-toolbar'>
                <div class='erp-search-container'>
                    <i class='fas fa-search erp-search-icon'></i>
                    <input type='text' class='erp-search-input' placeholder='Pesquisa geral...' id='pesquisa-geral-{$entidadeEsc}'>
                </div>

                <div class='erp-filters'>
                    <select class='erp-filter-select' id='filtro-status-{$entidadeEsc}'>
                        <option value=''>Todos os status</option>
                        <option value='S'>Ativo</option>
                        <option value='N'>Inativo</option>
                    </select>

                    <button class='erp-btn erp-btn-success btn-novo' type='button'>
                        <i class='fas fa-plus'></i> Novo Banco
                    </button>

                    <button class='erp-btn erp-btn-outline' id='btn-exportar-{$entidadeEsc}' type='button'>
                        <i class='fas fa-download'></i> Exportar
                    </button>

                    <button class='erp-btn erp-btn-outline' id='btn-limpar-filtros-{$entidadeEsc}' type='button'>
                        <i class='fas fa-times'></i> Limpar Filtros
                    </button>
                </div>
            </div>

            <!-- BARRA DE SELEÇÃO ERP -->
            <div class='erp-selection-bar' id='selectionBar-{$entidadeEsc}' style='display:none; gap:8px;'>
                <div class='erp-selection-info'>
                    <i class='fas fa-check-circle'></i>
                    <span id='selectedCount-{$entidadeEsc}'>0</span> itens selecionados
                </div>
                <div class='erp-selection-actions'>
                    <button class='erp-btn erp-btn-outline' id='btnClearSelection-{$entidadeEsc}' type='button'>
                        <i class='fas fa-times'></i> Limpar
                    </button>
                    <button class='erp-btn erp-btn-primary btn-delete-selected' id='btnDeleteSelected-{$entidadeEsc}' type='button' disabled>
                        <i class='fas fa-trash'></i> Excluir Seleção
                    </button>
                </div>
            </div>

            <!-- TABELA ERP COM FILTROS INDIVIDUAIS -->
            <div class='erp-table-container'>
                <table class='erp-table table table-sm table-hover mb-0'>
                    <thead>
                        <tr>
                            <th class='erp-checkbox-column' style='width:40px;'>
                                <input type='checkbox' id='selectAll-{$entidadeEsc}' class='select-all'>
                            </th>
                            {$this->renderCabecalhoComFiltros()}
                            <th class='erp-actions-column'>Ações</th>
                        </tr>
                    </thead>
                    <tbody id='dados-{$entidadeEsc}'>
                        {$this->renderLinhasComDadosReais()}
                    </tbody>
                </table>
            </div>

            <!-- PAGINAÇÃO ERP -->
            <div class='erp-pagination mt-2'>
                <div class='erp-pagination-info' id='info-paginacao-{$entidadeEsc}'>
                    {$this->getInfoPaginacao()}
                </div>
                <div class='erp-pagination-controls btn-group btn-group-sm' role='group' aria-label='Paginação'>
                    <!-- botões preenchidos pelo JS -->
                </div>
            </div>
        </div>";
        // Observação: o JavaScript foi removido daqui. Use public/js/ComponenteListagem.js (carregado no template principal).
    }

    /* -------------------- helpers para renderização e segurança -------------------- */

    protected function encontrarCampoPorLabel($label) {
        $campo = array_search($label, $this->mapaCampos, true);
        if ($campo === false || $campo === null) {
            return '';
        }
        return (string) $campo;
    }

    protected function renderCabecalhoComFiltros() {
        $html = '';
        // Aceita $this->colunas como array de labels ou array de arrays ['Campo'=>..,'Label'=>..]
        foreach ($this->colunas as $col) {
            if (is_array($col)) {
                $campo = $col['Campo'] ?? ($col['campo'] ?? '');
                $label = $col['Label'] ?? ($col['label'] ?? $campo);
            } else {
                $label = $col;
                $campo = $this->encontrarCampoPorLabel($label) ?: $label;
            }

            $placeholder = $this->getPlaceholderPorTipo($campo);
            $labelEsc = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
            $placeholderEsc = htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8');
            $campoEsc = htmlspecialchars($campo, ENT_QUOTES, 'UTF-8');
            $entidadeEsc = htmlspecialchars($this->entidade, ENT_QUOTES, 'UTF-8');

            $html .= "
            <th>
                <div class='erp-column-header'>
                    <div class='erp-column-title'>{$labelEsc}</div>
                    <div class='erp-column-filter-container'>
                        <input type='text'
                               class='form-control form-control-sm filtro-coluna filtro-coluna-{$entidadeEsc}'
                               placeholder='{$placeholderEsc}'
                               data-campo='{$campoEsc}'
                               title='Filtrar por {$labelEsc}'>
                    </div>
                </div>
            </th>";
        }
        return $html;
    }

    protected function getPlaceholderPorTipo($campo) {
        $campo = (string) $campo;
        if ($campo === '') return 'Filtrar...';

        if (strpos($campo, 'DATA') !== false || strpos($campo, 'DT_') !== false) {
            return 'dd/mm/aaaa';
        } elseif (strpos($campo, 'VALOR') !== false || strpos($campo, 'PRECO') !== false) {
            return '0,00';
        } elseif (in_array(strtoupper($campo), ['ATIVO', 'STATUS'], true)) {
            return 'S/N';
        } elseif (in_array(strtoupper($campo), ['ID', 'CODIGO', 'BA_BANCO'], true)) {
            return 'Número';
        } else {
            return 'Filtrar...';
        }
    }

    protected function renderLinhasComDadosReais() {
        if (empty($this->dados)) {
            return $this->renderEstadoVazio();
        }

        $html = '';
        foreach ($this->dados as $linhaDict) {
            $html .= $this->renderLinha($linhaDict);
        }
        return $html;
    }

    protected function renderLinha($dict) {
        $idRaw = $dict['ID'] ?? $dict['id'] ?? '';
        $idEsc = htmlspecialchars((string) $idRaw, ENT_QUOTES, 'UTF-8');
        $entidadeEsc = htmlspecialchars($this->entidade, ENT_QUOTES, 'UTF-8');

        $celulas = '';
        foreach ($this->colunas as $col) {
            if (is_array($col)) {
                $label = $col['Label'] ?? $col['Campo'] ?? '';
                $campo = $col['Campo'] ?? $col['campo'] ?? $label;
            } else {
                $label = $col;
                $campo = $this->encontrarCampoPorLabel($label) ?: $label;
            }

            $valor = $this->getValorCampo($dict, $campo);
            $valorFormatado = $this->formatarValor($campo, $valor);
            $celulas .= "<td data-campo='" . htmlspecialchars($campo, ENT_QUOTES, 'UTF-8') . "'>{$valorFormatado}</td>";
        }

        // checkbox id usa row-{id} para compatibilidade com JS
        $checkboxId = 'row-' . $idEsc;

        return "
        <tr class='erp-table-row' data-id='{$idEsc}' data-status='" . $this->getStatus($dict) . "'>
            <td class='erp-checkbox-column'>
                <input type='checkbox' class='row-checkbox' id='{$checkboxId}'>
            </td>
            {$celulas}
            <td class='erp-actions-column'>
                {$this->getBotoesAcao($idEsc)}
            </td>
        </tr>";
    }

    protected function getStatus($dict) {
        $ativo = $this->getValorCampo($dict, 'ATIVO');
        return ($ativo === 'S') ? 'ativo' : 'inativo';
    }

    protected function getValorCampo($dict, $campo) {
        if (!$campo) return '';
        if (array_key_exists($campo, $dict)) return $dict[$campo];
        $up = strtoupper($campo);
        if (array_key_exists($up, $dict)) return $dict[$up];
        $low = strtolower($campo);
        if (array_key_exists($low, $dict)) return $dict[$low];
        return '';
    }

    private function formatarValor($campo, $valor) {
        $campo = (string) $campo;

        // Data/hora
        if ($campo && in_array(strtoupper($campo), ['DATA_CRIACAO', 'DATA_ALTERACAO', 'DATA_INATIVACAO'], true)) {
            if ($valor) {
                $ts = strtotime($valor);
                if ($ts !== false) {
                    return htmlspecialchars(date('d/m/Y H:i:s', $ts), ENT_QUOTES, 'UTF-8');
                }
            }
            return '';
        }

        // Booleano
        if ($campo && in_array(strtoupper($campo), ['ATIVO', 'STATUS'], true)) {
            return ($valor === 'S') ? 'Sim' : 'Não';
        }

        // Monetário
        if ($campo && (strpos($campo, 'VALOR') !== false || strpos($campo, 'PRECO') !== false)) {
            $numero = $valor !== '' ? number_format((float)$valor, 2, ',', '.') : '0,00';
            return 'R$ ' . htmlspecialchars($numero, ENT_QUOTES, 'UTF-8');
        }

        return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
    }

    protected function getBotoesAcao($idEsc) {
        // Os botões de linha usam data-id para permitir delegação no JS
        return "
        <div style='display: flex; gap: 4px; justify-content: center;'>
            <button class='erp-btn erp-btn-outline btn-editar' data-id='{$idEsc}' title='Editar' type='button'>
                <i class='fas fa-edit'></i>
            </button>
            <button class='erp-btn erp-btn-outline btn-excluir' data-id='{$idEsc}' title='Excluir' type='button'>
                <i class='fas fa-trash'></i>
            </button>
        </div>";
    }

    protected function renderEstadoVazio() {
        $colunasCount = is_countable($this->colunas) ? count($this->colunas) : 0;
        $colspan = (int) $colunasCount + 2; // checkbox + colunas + ações
        return "
        <tr>
            <td colspan='{$colspan}' class='text-center py-4'>
                <div class='erp-empty-state'>
                    <i class='fas fa-database erp-empty-icon'></i>
                    <h4>Nenhum banco encontrado</h4>
                    <p>Não há bancos cadastrados no sistema ou ativos no momento.</p>
                    <button class='erp-btn erp-btn-success btn-novo' type='button'>
                        <i class='fas fa-plus'></i> Cadastrar Primeiro Banco
                    </button>
                </div>
            </td>
        </tr>";
    }

    protected function getInfoPaginacao() {
        $total = is_countable($this->dados) ? count($this->dados) : 0;
        if ($total === 0) {
            return 'Nenhum registro encontrado';
        } elseif ($total === 1) {
            return 'Mostrando 1 registro';
        } else {
            return "Mostrando {$total} registros";
        }
    }

    protected function sanitizePrefix(string $s): string {
        return preg_replace('/[^a-z0-9_-]/i', '', $s);
    }
}
?>