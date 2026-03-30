<?php
// app/controllers/FormulaController.php

require_once __DIR__ . '/../models/FormulaModel.php';
require_once __DIR__ . '/../views/templates/ComponenteListagem.php';
require_once __DIR__ . '/../views/templates/ComponenteFormulario.php';
require_once __DIR__ . '/PrincipalController.php'; // necessário para renderLayout

class FormulaController {
    
    /**
     * 🔹 Tela principal de Fórmulas (listagem + formulário)
     */
    public function frmFormula($id = null) {
        $formulaModel = new FormulaModel();

        $definicaoCampos  = $formulaModel->getCamposListagem();
        $dadosFormulas    = $formulaModel->getFormulasAtivos();
        $camposFormulario = $formulaModel->getCamposFormulario();
        $dadosFormulario  = $id ? $formulaModel->buscarPorId($id) : [];

        // 🔹 Converte para mapa associativo
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        // 🔹 Componentes
        $listagem   = new ComponenteListagem('formula', [], $dadosFormulas, $mapaCampos, ['pageSize' => 10]);
        $formulario = new ComponenteFormulario('formula', $camposFormulario, $dadosFormulario);

        $view_path = __DIR__ . '/../views/frmFormula.php';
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
     * GET /formula/{id}
     */
    public function buscarFormula($id) {
        $formulaModel = new FormulaModel();
        $formula = $formulaModel->buscarPorId($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($formula ?: []);
        exit;
    }

    /**
     * 🔹 Salvar Formula (novo ou edição)
     * POST /formula/salvar
     */
    public function salvarFormula() {
        $formulaModel = new FormulaModel();
        $dados = $_POST;

        // Normaliza ID (aceita 'id' ou 'ID')
        $id = $dados['id'] ?? $dados['ID'] ?? null;

        // Decide se é novo ou edição
        $resultado = !empty($id)
            ? $formulaModel->atualizar((int)$id, $dados)
            : $formulaModel->inserir($dados);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $resultado['success'],
            'message' => $resultado['success']
                ? '✅ Formula salva com sucesso'
                : '❌ Erro ao salvar formula',
            'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
        ]);
        exit;
    }

	/**
	 * 🔹 Excluir Formula
	 * DELETE /formula/delete/{id}
	 */
	public function excluirFormula($id) {
		$formulaModel = new FormulaModel();
		$resultado = $formulaModel->excluirPorId($id);

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode([
			'success' => $resultado['success'],
			'message' => $resultado['success']
				? '✅ Excluído com sucesso'
				: '❌ Erro ao excluir formula',
			'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
		]);
		exit;
	}

    /**
     * 🔹 Reload da listagem (usado pelo botão atualizar)
     * GET /formula/listar  ou  GET /formula/reloadFormula
     */
    public function reloadFormula() {
        $formulaModel = new FormulaModel();

        $dadosFormulas   = $formulaModel->getFormulasAtivos();
        $definicaoCampos = $formulaModel->getCamposListagem();
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        $listagem = new ComponenteListagem(
            'formula',
            [],
            $dadosFormulas,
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