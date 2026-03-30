<?php

require_once __DIR__ . '/../models/SistemaModel.php';
require_once __DIR__ . '/../views/templates/ComponenteListagem.php';
require_once __DIR__ . '/../views/templates/ComponenteSetup.php';
require_once __DIR__ . '/../views/templates/ComponenteFormularioSistema.php'; 

class SistemaController {
    
    public function frmSistema() {
        try {
            $sistemaModel = new SistemaModel();
            
            // 1. Busca definição dos campos do dicionário
            $definicaoCampos = $sistemaModel->getCamposListagem();
            if (!is_array($definicaoCampos)) {
                error_log("❌ Erro: getCamposListagem() não retornou array em frmSistema()");
                $definicaoCampos = [];
            }
            
            // 2. Prepara arrays para o componente
            $colunas = [];
            $mapaCampos = [];
            foreach ($definicaoCampos as $campo) {
                if (!isset($campo['Campo']) || !isset($campo['Label'])) {
                    error_log("❌ Erro: campo inválido em definição de campos do Sistema");
                    continue;
                }
                $colunas[] = $campo['Label'];
                $mapaCampos[$campo['Campo']] = $campo['Label'];
            }
            
            // 3. Busca dados reais dos sistemas/setup
            $dadosSistema = $sistemaModel->getSistemasAtivos();
            if (!is_array($dadosSistema)) {
                error_log("❌ Erro: getSistemasAtivos() não retornou array em frmSistema()");
                $dadosSistema = [];
            }
            
            // 4. Cria componentes
            $listagem = new ComponenteSetup('es_setup', $colunas, $dadosSistema, $mapaCampos);
            $formulario = new ComponenteFormulario('es_setup', [], $dadosSistema);
            
            // 5. Passa as variáveis para a view
            $view_path = __DIR__ . '/../views/frmSistema.php';
            if (file_exists($view_path)) {
                $this->carregarViewComDados($view_path, [
                    'listagem'   => $listagem,
                    'formulario' => $formulario,
                    'colunas'    => $colunas,
                    'dadosSetup' => $dadosSistema,
                    'mapaCampos' => $mapaCampos
                ]);
            } else {
                error_log("❌ Erro: view frmSistema.php não encontrada");
                echo "<p>Erro: view frmSistema.php não encontrada.</p>";
            }
        } catch (Throwable $e) {
            error_log("❌ Erro inesperado em SistemaController->frmSistema(): " . $e->getMessage());
            echo "<p>Erro interno ao carregar Sistema.</p>";
        }
    }
    
    /**
     * Método auxiliar para carregar view com variáveis
     */
    private function carregarViewComDados($caminhoView, $dados = []) {
        extract($dados);
        require_once $caminhoView;
    }
}
?>