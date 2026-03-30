<?php
// app/models/MeuPerfilModel.php

require_once __DIR__ . '/../config/Database.php';

class MeuPerfilModel {
    private $db;
    private $conn;

    public function __construct() {
        $this->db   = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * Busca todos os usuários do sistema
     */
    public function getTodosUsuarios() {
        try {
            if ($this->conn === null) {
                error_log("❌ Erro: conexão com banco não inicializada em MeuPerfilModel->getTodosUsuarios()");
                return [];
            }

            if (empty($_COOKIE['user_name'])) {
                error_log("❌ Erro: cookie 'user_name' não definido em MeuPerfilModel->getTodosUsuarios()");
                return [];
            }

            $sql = "SELECT modulo, nome, apelido, funcao, datahora, datasenha 
                    FROM ES_usuario  
                    WHERE apelido = :apelido
                    ORDER BY nome";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':apelido' => $_COOKIE['user_name']]);

            $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (!is_array($resultados)) {
                error_log("❌ Erro: resultado inválido em MeuPerfilModel->getTodosUsuarios()");
                return [];
            }

            return $resultados;
        } catch (PDOException $e) {
            error_log("❌ Erro em MeuPerfilModel->getTodosUsuarios(): " . $e->getMessage());
            return [];
        }
    }

    /**
     * Fecha a conexão
     */
    public function __destruct() {
        $this->conn = null;
    }
}
?>