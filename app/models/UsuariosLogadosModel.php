<?php
require_once __DIR__ . '/../config/Database.php';

class UsuariosLogadosModel {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * Busca todos os usuários do sistema
     */
   public function getTodosUsuarios() {
    try {
        error_log("🔍 Conectando ao banco...");
        
        $sql = "SELECT '' as nomeComputador, apelido, modulo, '' as diretorio, '' as versao, '' as inicioSessao
                FROM ES_usuario WHERE apelido = '".$_COOKIE['user_name']."'
                order by Apelido";
        
        error_log("📋 Executando SQL: " . $sql);
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        error_log("✅ Dados encontrados: " . count($resultados) . " registros");
        
        if (count($resultados) > 0) {
            error_log("📝 Primeiro registro: " . print_r($resultados[0], true));
        }
        
        return $resultados;
        
    } catch (PDOException $e) {
        error_log("❌ ERRO no Model: " . $e->getMessage());
        return [];
    }

}

    public function __destruct() {
        $this->conn = null;
    }
}
?>