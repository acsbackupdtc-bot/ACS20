<?php
// app/controllers/MoedaController.php

require_once __DIR__ . '/../models/MoedaModel.php';
require_once __DIR__ . '/../views/templates/ComponenteListagem.php';
require_once __DIR__ . '/../views/templates/ComponenteFormulario.php';
require_once __DIR__ . '/PrincipalController.php'; // necessário para renderLayout

class MoedaController {
    
    /**
     * 🔹 Tela principal de Moedas (listagem + formulário)
     */
    public function frmMoeda($id = null) {
        $moedaModel = new MoedaModel();

        $definicaoCampos  = $moedaModel->getCamposListagem();
        $dadosMoedas      = $moedaModel->getMoedaAtivos();
        $camposFormulario = $moedaModel->getCamposFormulario();
        $dadosFormulario  = $id ? $moedaModel->buscarPorId($id) : [];

        // 🔹 Converte para mapa associativo
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        // 🔹 Componentes
        $listagem   = new ComponenteListagem('moeda', [], $dadosMoedas, $mapaCampos, ['pageSize' => 10]);
        $formulario = new ComponenteFormulario('moeda', $camposFormulario, $dadosFormulario);

        $view_path = __DIR__ . '/../views/frmMoeda.php';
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
            $principalController->renderLayout('frmMoeda');
        }
    }

    /**
     * 🔹 Buscar Moeda por ID (usado no botão Alterar)
     * GET /moeda/{id}
     */
    public function buscarMoeda($id) {
        $moedaModel = new MoedaModel();
        $moeda = $moedaModel->buscarPorId($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($moeda ?: []);
        exit;
    }

    /**
     * 🔹 Salvar Moeda (novo ou edição)
     * POST /moeda/salvar
     */
    public function salvarMoeda() {
        $moedaModel = new MoedaModel();
        $dados = $_POST;

        // Normaliza ID (aceita 'id' ou 'ID')
        $id = $dados['id'] ?? $dados['ID'] ?? null;

        // Decide se é novo ou edição
        $resultado = !empty($id)
            ? $moedaModel->atualizar((int)$id, $dados)
            : $moedaModel->inserir($dados);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $resultado['success'],
            'message' => $resultado['success']
                ? '✅ Moeda salva com sucesso'
                : '❌ Erro ao salvar moeda',
            'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
        ]);
        exit;
    }

	/**
	 * 🔹 Excluir Moeda
	 * DELETE /moeda/delete/{id}
	 */
	public function excluirMoeda($id) {
		$moedaModel = new MoedaModel();
		$resultado = $moedaModel->excluirPorId($id);
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode([
			'success' => $resultado['success'],
			'message' => $resultado['success']
				? '✅ Excluído com sucesso'
				: '❌ Erro ao excluir moeda',
			'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
		]);
		exit;
	}

    /**
     * 🔹 Reload da listagem (usado pelo botão atualizar)
     * GET /moeda/listar  ou  GET /moeda/reloadMoeda
     */
    public function reloadMoeda() {
        $moedaModel = new MoedaModel();

        $dadosMoedas     = $moedaModel->getMoedaAtivos();
        $definicaoCampos = $moedaModel->getCamposListagem();
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        $listagem = new ComponenteListagem(
            'moeda',
            [],
            $dadosMoedas,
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