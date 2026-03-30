<?php
// app/controllers/BancoController.php

require_once __DIR__ . '/../models/UsuarioLogados.php';
require_once __DIR__ . '/../views/templates/ComponenteListagem.php';
require_once __DIR__ . '/../views/templates/ComponenteFormulario.php';

class BancoController {
    
    public function frmBanco() {
        $bancoModel = new BancoModel();
        
        // 1. Busca definição dos campos do dicionário
        $definicaoCampos = $bancoModel->getCamposListagem();
        
        // 2. Prepara arrays para o componente
        $colunas = [];      // Labels para o header
        $mapaCampos = [];   // Mapeamento Campo -> Label
        
        foreach ($definicaoCampos as $campo) {
            $colunas[] = $campo['Label'];
            
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }
        
        // 3. Busca dados reais dos bancos
        $dadosBancos = $bancoModel->getBancosAtivos();
        
        // 4. Cria componentes
        $listagem = new ComponenteListagem('banco', $colunas, $dadosBancos, $mapaCampos);
        $formulario = new ComponenteFormulario('banco', [
            ['nome' => 'codigo', 'label' => 'Código', 'tipo' => 'text'],
            ['nome' => 'nome', 'label' => 'Nome do Banco', 'tipo' => 'text'],
            ['nome' => 'status', 'label' => 'Status', 'tipo' => 'select']
        ]);
        
        // 5. Renderiza a view
        require_once __DIR__ . '/../views/frmBanco.php';
    }
    
    // Outros métodos para CRUD...
    public function salvarBanco() {
        // Lógica para salvar
    }
    
    public function excluirBanco() {
        // Lógica para excluir
    }
}
?>