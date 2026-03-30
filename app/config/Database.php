<?php
// app/models/Database.php

class Database {
    private $conn;

    public function __construct() {
        // Carrega as configurações
        $config = require __DIR__ . '/../config/db_config.php'; 

        $serverName   = $config['serverName'];
        $databaseName = $config['databaseName'];
        $uid          = $config['uid'];
        $pwd          = $config['pwd'];
        
        // DSN usando PDO_SQLSRV
        $dsn = "sqlsrv:Server=$serverName;Database=$databaseName";

        try {
            $this->conn = new PDO($dsn, $uid, $pwd);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            error_log("❌ Erro de conexão com SQL Server: " . $e->getMessage());
            $this->conn = null;
        }
    }

    /**
     * Executa SELECTs com parâmetros de forma segura.
     * @param string $sql
     * @param array $params
     * @return array
     */
    public function query($sql, $params = []) {
        if ($this->conn === null) {
            error_log("❌ Erro: tentativa de query sem conexão ativa");
            return [];
        }

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("❌ Erro ao executar query: " . $e->getMessage() . " | SQL: {$sql}");
            return [];
        }
    }

    /**
     * Executa INSERT/UPDATE/DELETE com parâmetros de forma segura.
     * @param string $sql
     * @param array $params
     * @return int número de linhas afetadas
     */
    public function execute($sql, $params = []): int {
        if ($this->conn === null) {
            error_log("❌ Erro: tentativa de execute sem conexão ativa");
            return 0;
        }

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("❌ Erro ao executar comando: " . $e->getMessage() . " | SQL: {$sql}");
            return 0;
        }
    }

    /**
     * Getter para a conexão PDO
     */
    public function getConnection() {
        if ($this->conn === null) {
            error_log("❌ Erro: conexão PDO não inicializada");
        }
        return $this->conn;
    }
}
?>