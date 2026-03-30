<?php
// app/controllers/BancoController.php

require_once __DIR__ . '/../models/BancoModel.php';
require_once __DIR__ . '/../views/templates/ComponenteListagem.php';
require_once __DIR__ . '/../views/templates/ComponenteFormulario.php';
require_once __DIR__ . '/PrincipalController.php'; // necessário para renderLayout

class BancoController {
    
    /**
     * 🔹 Tela principal de Bancos (listagem + formulário)
     */
    public function frmBanco($id = null) {
        $bancoModel = new BancoModel();

        $definicaoCampos  = $bancoModel->getCamposListagem();
        $dadosBancos      = $bancoModel->getBancosAtivos();
        $camposFormulario = $bancoModel->getCamposFormulario();
        $dadosFormulario  = $id ? $bancoModel->buscarPorId($id) : [];

        // 🔹 Converte para mapa associativo
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        // 🔹 Componentes
        $listagem   = new ComponenteListagem('banco', [], $dadosBancos, $mapaCampos, ['pageSize' => 10]);
        $formulario = new ComponenteFormulario('banco', $camposFormulario, $dadosFormulario);

        $view_path = __DIR__ . '/../views/frmBanco.php';
        $isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) 
                  && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        if ($isAjax) {
            ob_start();
            require $view_path;
            $conteudo = ob_get_clean();
            echo $conteudo;
            exit;
        } else {
            $principalController = new PrincipalController();
            $principalController->renderLayout('frmbanco');
        }
    }

    /**
     * 🔹 Buscar Banco por ID (usado no botão Alterar)
     * GET /banco/{id}
     */
    public function buscarBanco($id) {
        $bancoModel = new BancoModel();
        $banco = $bancoModel->buscarPorId($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($banco ?: []);
        exit;
    }

    /**
     * 🔹 Salvar Banco (novo ou edição)
     * POST /banco/salvar
     */
    public function salvarBanco() {
        $bancoModel = new BancoModel();
        $dados = $_POST;

        // Normaliza ID (aceita 'id' ou 'ID')
        $id = $dados['id'] ?? $dados['ID'] ?? null;

        // Decide se é novo ou edição
        $resultado = !empty($id)
            ? $bancoModel->atualizar((int)$id, $dados)
            : $bancoModel->inserir($dados);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $resultado['success'],
            'message' => $resultado['success']
                ? '✅ Banco salvo com sucesso'
                : '❌ Erro ao salvar banco',
            'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
        ]);
        exit;
    }

	/**
	 * 🔹 Excluir Banco
	 * DELETE /banco/delete/{id}
	 */
	public function excluirBanco($id) {
		$bancoModel = new BancoModel();
		$resultado = $bancoModel->excluirPorId($id);

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode([
			'success' => $resultado['success'],
			'message' => $resultado['success']
				? '✅ Excluído com sucesso'
				: '❌ Erro ao excluir banco',
			'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
		]);
		exit;
	}

    /**
     * 🔹 Reload da listagem (usado pelo botão atualizar)
     * GET /banco/listar  ou  GET /banco/reloadBanco
     */
    public function reloadBanco() {
        $bancoModel = new BancoModel();

        $dadosBancos     = $bancoModel->getBancosAtivos();
        $definicaoCampos = $bancoModel->getCamposListagem();

        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        $listagem = new ComponenteListagem(
            'banco',
            [],
            $dadosBancos,
            $mapaCampos,
            ['pageSize' => 10]
        );

        $response = [
            'tbody'      => $listagem->renderTbodyOnly(),
            'pagination' => $listagem->renderPagination()
        ];

        header('Content-Type: application/json; charset=utf-8');
        error_log("tbody length=" . strlen($response['tbody']));
        error_log("pagination length=" . strlen($response['pagination']));

        echo json_encode($response);
        exit;
    }
}
?>