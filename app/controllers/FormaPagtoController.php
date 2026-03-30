<?php
// app/controllers/FormaPagtoController.php

require_once __DIR__ . '/../models/FormaPagtoModel.php';
require_once __DIR__ . '/../views/templates/ComponenteListagem.php';
require_once __DIR__ . '/../views/templates/ComponenteFormulario.php';
require_once __DIR__ . '/PrincipalController.php'; // necessário para renderLayout

class FormaPagtoController {
    
    /**
     * 🔹 Tela principal de Formas de Pagamento (listagem + formulário)
     */
    public function frmFormaPagto($id = null) {
        $formaPagtoModel = new FormaPagtoModel();

        $definicaoCampos  = $formaPagtoModel->getCamposListagem();
        $dadosFormasPagto = $formaPagtoModel->getFormasPagtoAtivas();
        $camposFormulario = $formaPagtoModel->getCamposFormulario();
        $dadosFormulario  = $id ? $formaPagtoModel->buscarPorId($id) : [];

        // 🔹 Converte para mapa associativo
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        // 🔹 Componentes
        $listagem   = new ComponenteListagem('formapagto', [], $dadosFormasPagto, $mapaCampos, ['pageSize' => 10]);
        $formulario = new ComponenteFormulario('formapagto', $camposFormulario, $dadosFormulario);

        $view_path = __DIR__ . '/../views/frmFormaPagto.php';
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
            $principalController->renderLayout('frmFormaPagto');
        }
    }

    /**
     * 🔹 Buscar Forma de Pagamento por ID (usado no botão Alterar)
     * GET /formapagto/{id}
     */
    public function buscarFormaPagto($id) {
        $formaPagtoModel = new FormaPagtoModel();
        $formaPagto = $formaPagtoModel->buscarPorId($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($formaPagto ?: []);
        exit;
    }

    /**
     * 🔹 Salvar Forma de Pagamento (novo ou edição)
     * POST /formapagto/salvar
     */
    public function salvarFormaPagto() {
        $formaPagtoModel = new FormaPagtoModel();
        $dados = $_POST;

        // Normaliza ID (aceita 'id' ou 'ID')
        $id = $dados['id'] ?? $dados['ID'] ?? null;

        // Decide se é novo ou edição
        $resultado = !empty($id)
            ? $formaPagtoModel->atualizar((int)$id, $dados)
            : $formaPagtoModel->inserir($dados);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $resultado['success'],
            'message' => $resultado['success']
                ? '✅ Forma de Pagamento salva com sucesso'
                : '❌ Erro ao salvar forma de pagamento',
            'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
        ]);
        exit;
    }

	/**
	 * 🔹 Excluir Forma de Pagamento
	 * DELETE /formapagto/delete/{id}
	 */
	public function excluirFormaPagto($id) {
		$formaPagtoModel = new FormaPagtoModel();
		$resultado = $formaPagtoModel->excluirPorId($id);

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode([
			'success' => $resultado['success'],
			'message' => $resultado['success']
				? '✅ Excluído com sucesso'
				: '❌ Erro ao excluir forma de pagamento',
			'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
		]);
		exit;
	}

    /**
     * 🔹 Reload da listagem (usado pelo botão atualizar)
     * GET /formapagto/listar  ou  GET /formapagto/reloadFormaPagto
     */
    public function reloadFormaPagto() {
        $formaPagtoModel = new FormaPagtoModel();

        $dadosFormasPagto = $formaPagtoModel->getFormasPagtoAtivas();
        $definicaoCampos  = $formaPagtoModel->getCamposListagem();
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        $listagem = new ComponenteListagem(
            'formapagto',
            [],
            $dadosFormasPagto,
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