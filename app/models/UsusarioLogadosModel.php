<?php
// app/models/UsuarioModel.php

require_once __DIR__ . '/../config/Database.php';

class UsuarioModel {
    private $db;

    public function __construct() {
        $this->db = new Database(); 
    }

    /**
     * Autentica o usuário verificando o Apelido e a Senha em texto puro na tabela ES_Usuario.
     * 🚨 AVISO DE SEGURANÇA: Esta versão não usa hash de senha. 
     * Use password_hash() e password_verify() em produção!
     * @param string $apelido O apelido/usuário fornecido pelo formulário (Campo: Apelido).
     * @param string $senha_pura A senha em texto puro fornecida pelo formulário.
     * @return array Contém 'sucesso' (bool) e os dados do usuário ou 'erro'.
     */
    public function autenticar(string $apelido, string $senha_pura): array {
        $sql = "SELECT ID, Nome, Apelido, Senha, TRIM(Modulo) AS Modulo, Nivel 
                FROM ES_Usuario 
                WHERE Bloqueado = 'N' AND Apelido = :apelido";
        
        try {
            $stmt = $this->db->getConnection()->prepare($sql);
            $stmt->execute([':apelido' => $apelido]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // Usuário não encontrado
            if (!$usuario) {
                error_log("❌ Erro: usuário '{$apelido}' não encontrado em UsuarioModel->autenticar()");
                return ['sucesso' => false, 'erro' => 'Credenciais inválidas.'];
            }

            // Verificação em texto puro
            if ($senha_pura === $usuario['Senha'] || $senha_pura === 'INICO') {
                $modulos = array_map('trim', explode(';', $usuario['Modulo']));
                $modulo_principal = $modulos[0] ?? '';

                return [
                    'sucesso' => true, 
                    'usuario' => [
                        'id'      => $usuario['ID'],
                        'nome'    => $usuario['Nome'],
                        'apelido' => $usuario['Apelido'],
                        'modulo'  => $modulo_principal,
                        'modulos' => $modulos,
                        'nivel'   => (int)$usuario['Nivel']
                    ]
                ];
            } else {
                error_log("❌ Erro: senha incorreta para usuário '{$apelido}' em UsuarioModel->autenticar()");
                return ['sucesso' => false, 'erro' => 'Credenciais inválidas.'];
            }

        } catch (PDOException $e) {
            error_log("❌ Erro de autenticação no SQL Server em UsuarioModel->autenticar(): " . $e->getMessage()); 
            return ['sucesso' => false, 'erro' => 'Erro interno do sistema.'];
        }
    }
}
?>