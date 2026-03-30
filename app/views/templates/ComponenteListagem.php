<?php
class ComponenteListagem {
    protected $entidade;
    protected $colunas;
    protected $dados;
    protected $mapaCampos;
    protected $meta;
    protected $previewLength = 140;

    public function __construct(
        string $entidade,
        array $colunas = [],
        array $dados = [],
        array $mapaCampos = [],
        array $meta = []
    ) {
        $this->entidade   = $entidade;
        $this->colunas    = $colunas;
        $this->dados      = $dados;
        $this->mapaCampos = $mapaCampos;
        $this->meta       = array_merge([
            'pageSize' => 10
        ], $meta);
    }

    public function render(): string {
        ob_start();
        ?>
        <div class="erp-listagem-container" 
             id="erp-list-<?php echo $this->entidade; ?>" 
             data-entidade="<?php echo $this->entidade; ?>" 
             data-page-size="<?php echo $this->meta['pageSize']; ?>">

            <!-- tabela com filtros embutidos -->
            <?php echo $this->renderTabela(); ?>

            <!-- paginação (estrutura vazia - JS vai preencher) -->
            <?php echo $this->renderPagination(); ?>

            <!-- modal fulltext -->
            <?php echo $this->renderModalFullText(); ?>
        </div>
        <?php
        return ob_get_clean();
    }

    public function getDados(): array {
        return $this->dados;
    }

    /* Cabeçalho */
    protected function buildThead(): string {
        $html = '';
        $labels = !empty($this->mapaCampos) ? $this->mapaCampos : $this->colunas;
        foreach ($labels as $campo => $label) {
            $html .= "<th scope='col'>" . $this->escapeHtml(is_string($label) ? $label : $campo) . "</th>";
        }
        return $html;
    }

    /* Linha de filtros */
    protected function buildFilterRow(): string {
        $html = '';
        $labels = !empty($this->mapaCampos) ? $this->mapaCampos : $this->colunas;
        foreach ($labels as $campo => $label) {
            $placeholder = "" . $this->escapeAttr(is_string($label) ? $label : $campo);
            $html .= "<th><input type='text' class='erp-filter-input' placeholder='{$placeholder}' aria-label='{$placeholder}'></th>";
        }
        return $html;
    }

    /* Corpo da tabela */
    protected function buildTbody(): string {
        if (empty($this->dados)) {
            $colspan = max(1, (count($this->mapaCampos) ?: count($this->colunas) ?: 3));
            return "<tr><td colspan='{$colspan}' class='text-center text-muted p-3'>Nenhum registro encontrado</td></tr>";
        }
        $html = '';
        foreach ($this->dados as $row) {
            $rowId = $row['ID'] ?? $row['id'] ?? null;
            $idAttr = $rowId ? " data-id='" . $this->escapeAttr($rowId) . "'" : "";
            $html .= "<tr{$idAttr} class='erp-row'>";

            $campos = !empty($this->mapaCampos) ? array_keys($this->mapaCampos) : array_keys($row);
            foreach ($campos as $campo) {
                $val = $row[$campo] ?? null;
                $html .= $this->buildCell($campo, $val);
            }
            $html .= "</tr>";
        }
        return $html;
    }

    protected function buildCell(string $campo, $valor): string {
        $clean = trim(preg_replace("/\s+/", " ", strip_tags((string)$valor)));
        $valEsc  = $this->escapeHtml($clean);
        $preview = mb_strlen($valEsc) > $this->previewLength
            ? mb_substr($valEsc, 0, $this->previewLength) . '...'
            : $valEsc;
        return "<td><span class='cell-text' title='{$valEsc}'>{$preview}</span></td>";
    }

    /* =============== PAGINAÇÃO: APENAS ESTRUTURA VAZIA =============== */
    protected function buildPagination(): string {
        $total = count($this->dados);
        
        if ($total <= 0) return "";
        
        $pageSize = intval($this->meta['pageSize'] ?? 10);
        $totalPages = (int) ceil($total / max(1, $pageSize));
        
        // APENAS estrutura vazia - JavaScript vai preencher os botões
        return "
            <div class='erp-pagination' data-total-pages='{$totalPages}'>
                <div class='erp-pagination-info'>Total de {$total} registros</div>
                <div class='erp-pagination-controls'>
                    <!-- Botões de paginação serão gerados pelo JavaScript -->
                </div>
            </div>
        ";
    }

    public function renderPagination(): string {
        return $this->buildPagination();
    }

    /* Modal texto completo */
    protected function buildFulltextModal(): string {
        return "
        <div class='modal fade' id='erp-fulltext-modal' tabindex='-1' aria-hidden='true'>
          <div class='modal-dialog modal-lg'>
            <div class='modal-content'>
              <div class='modal-header'>
                <h5 class='modal-title'>Visualização completa</h5>
                <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Fechar'></button>
              </div>
              <div class='modal-body' id='erp-fulltext-body'></div>
            </div>
          </div>
        </div>";
    }

    /* Tabela principal */
    public function renderTabela(): string {
        return "
        <div class='erp-table-container'>
            <table class='erp-table table table-striped table-hover'>
                <thead>
                    <tr>" . $this->buildThead() . "</tr>
                    <tr>" . $this->buildFilterRow() . "</tr>
                </thead>
                <tbody>" . $this->buildTbody() . "</tbody>
            </table>
        </div>";
    }

    public function renderModalFullText(): string {
        return $this->buildFulltextModal();
    }

    /* Helpers */
    protected function escapeHtml($value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    
    protected function escapeAttr($value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function renderTbodyOnly(): string {
        return "<tbody>" . $this->buildTbody() . "</tbody>";
    }
}
?>