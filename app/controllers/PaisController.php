<?php
// app/controllers/PaisController.php

require_once __DIR__ . '/../models/PaisModel.php';
require_once __DIR__ . '/../views/templates/ComponenteListagem.php';
require_once __DIR__ . '/../views/templates/ComponenteFormulario.php';
require_once __DIR__ . '/PrincipalController.php'; // necessário para renderLayout

class PaisController {
    
    /**
     * 🔹 Tela principal de Países (listagem + formulário)
     */
    public function frmPais($id = null) {
        $paisModel = new PaisModel();

        $definicaoCampos  = $paisModel->getCamposListagem();
        $dadosPaises      = $paisModel->getPaisesAtivos();
        $camposFormulario = $paisModel->getCamposFormulario();
        $dadosFormulario  = $id ? $paisModel->buscarPorId($id) : [];

        // 🔹 Converte para mapa associativo
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        // 🔹 Componentes
        $listagem   = new ComponenteListagem('pais', [], $dadosPaises, $mapaCampos, ['pageSize' => 10]);
        $formulario = new ComponenteFormulario('pais', $camposFormulario, $dadosFormulario);

        $view_path = __DIR__ . '/../views/frmPais.php';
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
            $principalController->renderLayout('frmpais');
        }
    }

    /**
     * 🔹 Buscar Pais por ID (usado no botão Alterar)
     * GET /pais/{id}
     */
    public function buscarPais($id) {
        $paisModel = new PaisModel();
        $pais = $paisModel->buscarPorId($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($pais ?: []);
        exit;
    }

    /**
     * 🔹 Salvar Pais (novo ou edição)
     * POST /pais/salvar
     */
    public function salvarPais() {
        $paisModel = new PaisModel();
        $dados = $_POST;

        // Normaliza ID (aceita 'id' ou 'ID')
        $id = $dados['id'] ?? $dados['ID'] ?? null;

        // Decide se é novo ou edição
        $resultado = !empty($id)
            ? $paisModel->atualizar((int)$id, $dados)
            : $paisModel->inserir($dados);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $resultado['success'],
            'message' => $resultado['success']
                ? '✅ Pais salvo com sucesso'
                : '❌ Erro ao salvar pais',
            'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
        ]);
        exit;
    }

	/**
	 * 🔹 Excluir Pais
	 * DELETE /pais/delete/{id}
	 */
	public function excluirPais($id) {
		$paisModel = new PaisModel();
		$resultado = $paisModel->excluirPorId($id);

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode([
			'success' => $resultado['success'],
			'message' => $resultado['success']
				? '✅ Excluído com sucesso'
				: '❌ Erro ao excluir pais  ',
			'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
		]);
		exit;
	}

    /**
     * 🔹 Reload da listagem (usado pelo botão atualizar)
     * GET /pais/listar  ou  GET /pais/reloadPais
     */
    public function reloadPais() {
        $paisModel = new PaisModel();
        $dadosPaises     = $paisModel->getPaisesAtivos();
        $definicaoCampos = $paisModel->getCamposListagem();

        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        $listagem = new ComponenteListagem(
            'pais',
            [],
            $dadosPaises,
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