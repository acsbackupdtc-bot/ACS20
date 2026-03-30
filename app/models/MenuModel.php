<?php
// app/models/MenuModel.php

require_once __DIR__ . '/../config/Database.php'; 

class MenuModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Busca os itens de menu na tabela ES_DICT para um módulo específico.
     * @param string $modulo O módulo ativo do usuário (ex: 'ACS').
     * @return array Um array de arrays contendo as colunas 'Nome' e 'Texto' do DB.
     */
    public function getMenuData(string $modulo): array {
        $sql = "SELECT Nome, Texto 
                FROM es_dict 
                WHERE TABELA = 'ES_MENU' 
                  AND GRUPO = ? 
                  AND Nome IS NOT NULL";

        $params = [$modulo];

        try {
            $results = $this->db->query($sql, $params);

            if (!is_array($results)) {
                error_log("❌ Erro: resultado inválido em MenuModel->getMenuData() para módulo '{$modulo}'");
                return [];
            }

            return $results ?: [];
        } catch (Exception $e) {
            error_log("❌ Erro em MenuModel->getMenuData(): " . $e->getMessage());
            return [];
        }
    }
}
?>