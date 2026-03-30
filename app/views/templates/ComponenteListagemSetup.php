<?php
// app/views/templates/ComponenteListagem.php

class ComponenteListagem {
    protected $entidade;
    protected $colunas;
    protected $dados;
    protected $mapaCampos;
    protected $meta;

    // Colunas que podem permitir quebra (usar com cuidado; quebra altura fixa)
    protected $wrapCols = ['BA_INSTRUCAO', 'OBSERVACAO', 'DESCRICAO'];

    // Quantidade de caracteres exibidos na célula (preview)
    protected $previewLength = 140;

    public function __construct(string $entidade, array $colunas = [], array $dados = [], array $mapaCampos = [], array $meta = []) {
        $this->entidade = $entidade;
        $this->colunas = $colunas;
        $this->dados = $dados;
        $this->mapaCampos = $mapaCampos;
        $this->meta = $meta;
    }

    public function render(): string {
        $theadCols = $this->buildThead();
        $tbody = $this->buildTbody();
        $pagination = $this->buildPagination();
        $modalHtml = $this->buildFulltextModal();

        return "
        <div class='erp-listagem-container' id='erp-list-{$this->entidade}'>
          <div class='erp-listagem-header'>
            <h2 class='erp-listagem-title'><i class='fas fa-university'></i> Cadastro de teste " . $this->escapeHtml(ucfirst($this->entidade)) . "</h2>
          </div>

          <div class='erp-toolbar'>
            <div class='erp-search-container'>
              <i class='fas fa-search erp-search-icon'></i>
              <input type='text' class='erp-search-input' placeholder='Pesquisar...' data-entidade='{$this->entidade}'>
            </div>

            <div class='erp-filters'>
              <button class='erp-btn erp-btn-success btn-novo' data-entidade='{$this->entidade}'><i class='fas fa-plus'></i> Novo</button>
              <button class='erp-btn erp-btn-outline btn-export' data-entidade='{$this->entidade}'><i class='fas fa-download'></i> Exportar</button>
              <button class='erp-btn erp-btn-outline' id='btnDeleteSelected-{$this->entidade}' style='margin-left:8px;'><i class='fas fa-trash'></i> Excluir Seleção</button>
            </div>
          </div>

          <div class='erp-selection-bar' id='selectionBar-{$this->entidade}' style='display:none;'>
            <div class='erp-selection-info'><i class='fas fa-check-circle'></i> <span id='selectedCount-{$this->entidade}'>0</span> itens selecionados</div>
            <div class='erp-selection-actions'><button class='erp-btn erp-btn-outline' id='btnClearSelection-{$this->entidade}'>Limpar</button><button class='erp-btn erp-btn-primary' id='btnDeleteSelected-{$this->entidade}'>Excluir Seleção</button></div>
          </div>

          <div class='erp-table-container'>
            <table class='erp-table'>
              <thead>
                <tr>
                  <th class='erp-checkbox-column'><input type='checkbox' id='selectAll-{$this->entidade}'></th>
                  {$theadCols}
                </tr>
              </thead>
              <tbody>
                {$tbody}
              </tbody>
            </table>
          </div>

          {$pagination}
        </div>

        {$modalHtml}
        ";
    }

    protected function buildThead(): string {
        if (!empty($this->mapaCampos)) {
            $html = '';
            foreach ($this->mapaCampos as $campo => $label) {
                $html .= "<th>" . $this->escapeHtml($label) . "</th>";
            }
            return $html;
        }
        if (!empty($this->colunas)) {
            $html = '';
            foreach ($this->colunas as $label) {
                $html .= "<th>" . $this->escapeHtml($label) . "</th>";
            }
            return $html;
        }
        return "<th>Código</th><th>Nome</th><th>Agência</th><th>Status</th>";
    }

    protected function buildTbody(): string {
        if (empty($this->dados) || !is_array($this->dados)) {
            $colspan = max(1, (count($this->mapaCampos) ?: count($this->colunas) ?: 4) + 1);
            return "<tr><td colspan='{$colspan}' style='text-align:center;padding:16px;color:#6b7280;'>Nenhum registro encontrado</td></tr>";
        }

        $html = '';
        foreach ($this->dados as $row) {
            $id = $this->getRowId($row);
            $html .= "<tr class='table-row' data-id='" . $this->escapeHtml($id) . "'>";
            $html .= "<td class='erp-checkbox-column'><input type='checkbox' class='row-checkbox' /></td>";

            if (!empty($this->mapaCampos)) {
                foreach ($this->mapaCampos as $campo => $label) {
                    $val = $row[$campo] ?? null;
                    $html .= $this->buildCell($campo, $val);
                }
            } else {
                foreach ($row as $campo => $val) {
                    $html .= $this->buildCell($campo, $val);
                }
            }

            $html .= "</tr>";
        }
        return $html;
    }

    // Gera <td> sem tags de bloco e com .cell-inner/.cell-text. Se $campo estiver em $wrapCols, aplica td.cell-wrap
    protected function buildCell(string $campo, $valor): string {
        // normalizar/limpar conteúdo para evitar blocos e quebras que aumentem a linha
        $raw = (string)($valor ?? '');

        // 1) remover tags HTML
        $clean = strip_tags($raw);

        // 2) normalizar quebras de linha e espaços múltiplos
        $clean = preg_replace("/\r\n|\r|\n/", " ", $clean);
        $clean = preg_replace("/\s+/", " ", $clean);
        $clean = trim($clean);

        // 3) escape seguro
        $valEsc = $this->escapeHtml($clean);

        // 4) preview truncado para exibição na célula
        $preview = mb_strlen($valEsc, 'UTF-8') > $this->previewLength ? mb_substr($valEsc, 0, $this->previewLength, 'UTF-8') . '...' : $valEsc;

        // 5) td class (se wrap permitido)
        $tdClass = in_array($campo, $this->wrapCols, true) ? 'cell-wrap' : '';

        // Campo NOME com ícone (não aumenta a altura)
        if (stripos($campo, 'NOME') !== false) {
            $icon = "<div style='width:32px;height:32px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;flex:0 0 32px;'><i class='fas fa-university'></i></div>";
            $text = "<span class='cell-text' title='{$valEsc}'>{$preview}</span>";
            return "<td class='{$tdClass}'><div class='cell-inner'>{$icon}{$text}</div></td>";
        }

        // Campo de status como badge
        if (stripos($campo, 'ATIV') !== false || stripos($campo, 'STATUS') !== false) {
            $ativo = (strtoupper((string)$valor) === 'S' || $valor === 1 || strtoupper((string)$valor) === 'TRUE');
            $badgeClass = $ativo ? 'erp-badge erp-badge-success' : 'erp-badge';
            $inner = "<span class='{$badgeClass}' title='{$valEsc}'>" . ($ativo ? 'Ativo' : 'Inativo') . "</span>";
            return "<td class='{$tdClass}'><div class='cell-inner'>{$inner}</div></td>";
        }

        // Padrão: célula truncada com title contendo o texto completo
        $inner = "<span class='cell-text' title='{$valEsc}'>{$preview}</span>";
        return "<td class='{$tdClass}'><div class='cell-inner'>{$inner}</div></td>";
    }

    protected function buildPagination(): string {
        $total = intval($this->meta['totalItems'] ?? 0);
        $page = intval($this->meta['currentPage'] ?? 1);
        $pageSize = intval($this->meta['pageSize'] ?? 10);

        if ($total <= 0) return "";

        $totalPages = (int) ceil($total / max(1, $pageSize));
        $start = ($page - 1) * $pageSize + 1;
        $end = min($total, $page * $pageSize);

        $controls = "<div class='erp-pagination-controls'>";
        $controls .= "<button class='erp-page-btn page-prev' data-page='" . max(1, $page - 1) . "'>&laquo;</button>";

        $from = max(1, $page - 2);
        $to = min($totalPages, $page + 2);
        for ($p = $from; $p <= $to; $p++) {
            $active = $p === $page ? ' active' : '';
            $controls .= "<button class='erp-page-btn{$active}' data-page='{$p}'>{$p}</button>";
        }

        $controls .= "<button class='erp-page-btn page-next' data-page='" . min($totalPages, $page + 1) . "'>&raquo;</button>";
        $controls .= "</div>";

        return "
            <div class='erp-pagination'>
                <div class='erp-pagination-info'>Mostrando {$start}-{$end} de {$total} registros</div>
                {$controls}
            </div>
        ";
    }

    protected function buildFulltextModal(): string {
        return "
        <div id='erp-fulltext-backdrop' style='display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:9000;'></div>
        <div id='erp-fulltext-modal' style='display:none;position:fixed;top:8%;left:50%;transform:translateX(-50%);width:86%;max-width:900px;background:#fff;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.2);z-index:10000;padding:18px;'>
          <div style='display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;'>
            <strong>Conteúdo</strong>
            <button id='erp-fulltext-close' style='background:transparent;border:0;font-size:20px;cursor:pointer;'>×</button>
          </div>
          <div id='erp-fulltext-body' style='white-space:pre-wrap;color:#111;max-height:60vh;overflow:auto;'></div>
        </div>

        <script>
        (function(){
            document.addEventListener('click', function(e){
                var el = e.target;
                if (el && el.classList && el.classList.contains('cell-text')) {
                    var text = el.getAttribute('title') || el.textContent || '';
                    document.getElementById('erp-fulltext-body').textContent = text;
                    document.getElementById('erp-fulltext-backdrop').style.display = 'block';
                    document.getElementById('erp-fulltext-modal').style.display = 'block';
                }
                if (el && (el.id === 'erp-fulltext-close' || el.id === 'erp-fulltext-backdrop')) {
                    document.getElementById('erp-fulltext-backdrop').style.display = 'none';
                    document.getElementById('erp-fulltext-modal').style.display = 'none';
                }
            }, false);
        })();
        </script>
        ";
    }

    protected function getRowId(array $row) {
        foreach (['ID','Id','id','Codigo','CODIGO','codigo'] as $k) {
            if (isset($row[$k]) && $row[$k] !== null && $row[$k] !== '') return $row[$k];
        }
        return md5(json_encode($row));
    }

    protected function escapeHtml($value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
?>