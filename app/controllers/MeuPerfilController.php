<?php

require_once __DIR__ . '/../models/MeuPerfilModel.php'; 

class MeuPerfilController {
    
    public static function carregarDadosPerfil() {
        try {
            $model = new MeuPerfilModel();
            $registrosMeuPerfil = $model->getTodosUsuarios();

            // Se não retornar array válido, loga erro
            if (!is_array($registrosMeuPerfil)) {
                error_log("❌ Erro: getTodosUsuarios() não retornou array em carregarDadosPerfil()");
                return [];
            }

            return $registrosMeuPerfil;
            
        } catch (Exception $e) {
            error_log("❌ Erro em MeuPerfilController->carregarDadosPerfil(): " . $e->getMessage());
            return [];
        }
    }
}
?>