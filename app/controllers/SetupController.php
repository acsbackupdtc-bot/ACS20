<?php
// app/controllers/SetupController.php

require_once __DIR__ . '/../models/SetupModel.php';
require_once __DIR__ . '/../views/templates/ComponenteListagem.php';
require_once __DIR__ . '/../views/templates/ComponenteSetup.php'; 

class SetupController {
    
    public function frmSetup() {
        try {
            $setupModel = new SetupModel();

            // 1. Busca definição dos campos
            $definicaoCampos = $setupModel->getCamposListagem();
            if (!is_array($definicaoCampos)) {
                error_log("❌ Erro: getCamposListagem() não retornou array em frmSetup()");
                $definicaoCampos = [];
            }

            // 2. Prepara arrays para o componente
            $colunas = [];
            $mapaCampos = [];
            foreach ($definicaoCampos as $campo) {
                if (!isset($campo['Campo']) || !isset($campo['Label'])) {
                    error_log("❌ Erro: campo inválido em definição de campos do Setup");
                    continue;
                }
                $colunas[] = $campo['Label'];
                $mapaCampos[$campo['Campo']] = $campo['Label'];
            }

            // 3. Busca dados reais dos setups
            $dadosSetup = $setupModel->getSetupsAtivos();
            if (!is_array($dadosSetup)) {
                error_log("❌ Erro: getSetupsAtivos() não retornou array em frmSetup()");
                $dadosSetup = [];
            }

            // 4. Cria componentes
            $listagem = new ComponenteSetup('es_setup', $colunas, $dadosSetup, $mapaCampos);
            $formulario = new ComponenteListagem('es_setup', [
                ['nome' => 'codigo', 'label' => 'Código', 'tipo' => 'text'],
                ['nome' => 'nome', 'label' => 'Nome do setup', 'tipo' => 'text'],
                ['nome' => 'status', 'label' => 'Status', 'tipo' => 'select']
            ]);

            // 5. Renderiza a view
            $view_path = __DIR__ . '/../views/frmSetup.php';
            if (file_exists($view_path)) {
                require_once $view_path;
            } else {
                error_log("❌ Erro: view frmSetup.php não encontrada");
                echo "<p>Erro: view frmSetup.php não encontrada.</p>";
            }
        } catch (Throwable $e) {
            error_log("❌ Erro inesperado em SetupController->frmSetup(): " . $e->getMessage());
            echo "<p>Erro interno ao carregar Setup.</p>";
        }
    }
    
    public function salvarSetup() {
        try {
            // Lógica para salvar
        } catch (Throwable $e) {
            error_log("❌ Erro em SetupController->salvarSetup(): " . $e->getMessage());
        }
    }
    
    public function excluirSetup() {
        try {
            // Lógica para excluir
        } catch (Throwable $e) {
            error_log("❌ Erro em SetupController->excluirSetup(): " . $e->getMessage());
        }
    }
}
?>