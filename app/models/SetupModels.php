<?php
// app/models/SetupModel.php

require_once __DIR__ . '/../config/Database.php';

class SetupModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Verifica a estrutura real da tabela ES_Dict
     */
    public function debugEstruturaDict(): array {
        $sql = "SELECT TOP 5 * FROM ES_Dict WHERE UPPER(Tabela) = UPPER('SETUP')"; 
        try {
            $results = $this->db->query($sql);
            return $results ?: [];
        } catch (Exception $e) {
            error_log("❌ Erro ao debug ES_Dict para SETUP: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Busca os campos visíveis para listagem na tabela ES_SETUP
     */
    public function getCamposListagem(): array {
        $sql = "SELECT * FROM es_setup WHERE Chave LIKE '_ESC_%'";
        try {
            $results = $this->db->query($sql);
            $campos = [];
            foreach ($results as $row) {
                if (!isset($row['campo']) || !isset($row['label'])) {
                    error_log("❌ Erro: colunas 'campo' ou 'label' não encontradas em es_setup");
                    continue;
                }
                $campos[] = ['Campo' => $row['campo'], 'Label' => $row['label']]; 
            }
            return $campos ?: [];
        } catch (Exception $e) {
            error_log("❌ Erro ao buscar campos da listagem em es_setup: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Paginação eficiente usando OFFSET/FETCH
     */
    public function buscarComPaginacao(array $filtros, int $page, int $pageSize): array {
        $q      = trim($filtros['q'] ?? '');
        $status = trim($filtros['status'] ?? '');
        $page   = max(1, (int)$page);
        $pageSize = max(1, (int)$pageSize);
        $offset = ($page - 1) * $pageSize;

        $camposVisiveis = $this->getCamposListagem();
        if (!is_array($camposVisiveis)) $camposVisiveis = [];

        $selectCols = array_map(fn($c) => $c['Campo'], $camposVisiveis);
        if (empty($selectCols)) $selectCols = ['ID','NOME','BA_SETUP','ATIVO']; 

        $params = [];
        $where  = [];

        if ($q !== '') {
            $where[] = "((UPPER(NOME) LIKE UPPER(?)) OR (UPPER(BA_SETUP) LIKE UPPER(?)))";
            $like = '%' . $q . '%';
            $params[] = $like;
            $params[] = $like;
        }

        if ($status === 'S' || $status === 'N') {
            $where[] = "ATIVO = ?";
            $params[] = $status;
        }

        $whereSql = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        // Conta total
        $sqlCount = "SELECT COUNT(1) AS total FROM es_setup {$whereSql}";
        $totalItems = 0;
        try {
            $countResult = $this->db->query($sqlCount, $params);
            if (!empty($countResult) && isset($countResult[0]['total'])) {
                $totalItems = (int)$countResult[0]['total'];
            }
        } catch (Exception $e) {
            error_log("❌ Erro em buscarComPaginacao (count): " . $e->getMessage());
        }

        // Página com OFFSET/FETCH
        $sqlPage = "SELECT " . implode(', ', $selectCols) . " 
                     FROM es_setup
                     {$whereSql}
                     ORDER BY ID
                     OFFSET ? ROWS FETCH NEXT ? ROWS ONLY";
        $pageParams = array_merge($params, [$offset, $pageSize]);

        $items = [];
        try {
            $res = $this->db->query($sqlPage, $pageParams);
            if (is_array($res)) $items = $res;
        } catch (Exception $e) {
            error_log("❌ Erro em buscarComPaginacao (page): " . $e->getMessage());
        }

        return ['items' => $items, 'totalItems' => $totalItems];
    }

    /**
     * Busca setups ativos
     */
    public function getSetupsAtivos(): array {
        $camposVisiveis = $this->getCamposListagem();
        if (!is_array($camposVisiveis)) $camposVisiveis = [];

        $camposSelect = [];
        foreach ($camposVisiveis as $campo) {
            $camposSelect[] = $campo['Campo'];
        }

        $sql = "SELECT " . implode(', ', $camposSelect) . " FROM es_setup ORDER BY ID";
        try {
            $results = $this->db->query($sql);
            if (empty($results)) {
                error_log("❌ Erro: nenhum setup ativo encontrado em es_setup");
                return [];
            }
            return $results;
        } catch (Exception $e) {
            error_log("❌ Erro ao buscar setups reais: " . $e->getMessage());
            $this->debugEstruturaSetup();
            return [];
        }
    }

    /**
     * Verifica a estrutura real da tabela SETUP
     */
    public function debugEstruturaSetup(): array {
        $sql = "SELECT TOP 3 * FROM es_setup";
        try {
            $results = $this->db->query($sql);
            return $results ?: [];
        } catch (Exception $e) {
            error_log("❌ Erro ao debug es_setup: " . $e->getMessage());
            return [];
        }
    }
}
?>