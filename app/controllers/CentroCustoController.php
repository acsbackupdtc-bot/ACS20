<?php
// app/controllers/CentroCustoController.php

require_once __DIR__ . '/../models/CentroCustoModel.php';
require_once __DIR__ . '/../views/templates/ComponenteListagem.php';
require_once __DIR__ . '/../views/templates/ComponenteFormulario.php';
require_once __DIR__ . '/PrincipalController.php'; // necessário para renderLayout

class CentroCustoController {
    
    /**
     * 🔹 Tela principal de Centros de Custo (listagem + formulário)
     */
    public function frmCCusto($id = null) {
        $centroCustoModel = new CentroCustoModel();

        $definicaoCampos  = $centroCustoModel->getCamposListagem();
        $dadosCentrosCusto = $centroCustoModel->getCentroCustosAtivos();
        $camposFormulario = $centroCustoModel->getCamposFormulario();
        $dadosFormulario  = $id ? $centroCustoModel->buscarPorId($id) : [];

        // 🔹 Converte para mapa associativo
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        // 🔹 Componentes
        $listagem   = new ComponenteListagem('centroCusto', [], $dadosCentrosCusto, $mapaCampos, ['pageSize' => 10]);
        $formulario = new ComponenteFormulario('centroCusto', $camposFormulario, $dadosFormulario);

        $view_path = __DIR__ . '/../views/frmccusto.php';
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
            $principalController->renderLayout('frmccusto');
        }
    }

    /**
     * 🔹 Buscar Centro de Custo por ID (usado no botão Alterar)
     * GET /centroCusto/{id}
     */
    public function buscarCentroCusto($id) {
        $centroCustoModel = new CentroCustoModel();
        $centroCusto = $centroCustoModel->buscarPorId($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($centroCusto ?: []);
        exit;
    }

    /**
     * 🔹 Salvar Centro de Custo (novo ou edição)
     * POST /centroCusto/salvar
     */
    public function salvarCentroCusto() {
        $centroCustoModel = new CentroCustoModel();
        $dados = $_POST;

        // Normaliza ID (aceita 'id' ou 'ID')
        $id = $dados['id'] ?? $dados['ID'] ?? null;

        // Decide se é novo ou edição
        $resultado = !empty($id)
            ? $centroCustoModel->atualizar((int)$id, $dados)
            : $centroCustoModel->inserir($dados);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $resultado['success'],
            'message' => $resultado['success']
                ? '✅ Centro de Custo salvo com sucesso'
                : '❌ Erro ao salvar centro de custo',
            'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
        ]);
        exit;
    }

	/**
	 * 🔹 Excluir CentroCusto
	 * DELETE /centroCusto/delete/{id}
	 */
	public function excluirCentroCusto($id) {
		$centroCustoModel = new CentroCustoModel();
		$resultado = $centroCustoModel->excluirPorId($id);

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode([
			'success' => $resultado['success'],
			'message' => $resultado['success']
				? '✅ Excluído com sucesso'
				: '❌ Erro ao excluir centro de custo',
			'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
		]);
		exit;
	}

    /**
     * 🔹 Reload da listagem (usado pelo botão atualizar)
     * GET /banco/listar  ou  GET /banco/reloadCentroCusto
     */
    public function reloadCentroCusto() {
        $centroCustoModel = new CentroCustoModel();

        $dadosCentroCusto     = $centroCustoModel->getCentroCustosAtivos();
        $definicaoCampos = $centroCustoModel->getCamposListagem();

        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        $listagem = new ComponenteListagem(
            'centroCusto',
            [],
            $dadosCentroCusto,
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