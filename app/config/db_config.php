<?php
// app/config/db_config.php

$config = [
    'serverName'   => 'DESKTOP-96BFS51',   // Nome do servidor SQL
    'databaseName' => 'BemaTintas',        // Nome do banco de dados
    'uid'          => 'sa',                // Usuário SQL Server
    'pwd'          => 'masterkey',         // Senha SQL Server
    'port'         => '1433'               // Porta padrão do SQL Server
];

// 🔒 Validação básica: se algum campo essencial estiver vazio, loga erro
foreach (['serverName','databaseName','uid','pwd','port'] as $key) {
    if (empty($config[$key])) {
        error_log("❌ Erro: configuração '{$key}' ausente ou inválida em db_config.php");
    }
}

return $config;
?>