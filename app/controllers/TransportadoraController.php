<?php
// app/controllers/TransportadoraController.php

require_once __DIR__ . '/../models/TransportadoraModel.php';
require_once __DIR__ . '/../views/templates/ComponenteListagem.php';
require_once __DIR__ . '/../views/templates/ComponenteFormulario.php';
require_once __DIR__ . '/PrincipalController.php'; // necessário para renderLayout

class TransportadoraController {
    
    /**
     * 🔹 Tela principal de Transportadoras (listagem + formulário)
     */
    public function frmTransportadora($id = null) {
        $transportadoraModel = new TransportadoraModel();

        $definicaoCampos  = $transportadoraModel->getCamposListagem();
        $dadosTransportadoras = $transportadoraModel->getTransportadorasAtivas();
        $camposFormulario = $transportadoraModel->getCamposFormulario();
        $dadosFormulario  = $id ? $transportadoraModel->buscarPorId($id) : [];

        // 🔹 Converte para mapa associativo
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        // 🔹 Componentes
        $listagem   = new ComponenteListagem('transportadora', [], $dadosTransportadoras, $mapaCampos, ['pageSize' => 10]);
        $formulario = new ComponenteFormulario('transportadora', $camposFormulario, $dadosFormulario);

        $view_path = __DIR__ . '/../views/frmTransportadora.php';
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
            $principalController->renderLayout('frmtransportadora');
        }
    }

    /**
     * 🔹 Buscar Transportadora por ID (usado no botão Alterar)
     * GET /transportadora/{id}
     */
    public function buscarTransportadora($id) {
        $transportadoraModel = new TransportadoraModel();
        $transportadora = $transportadoraModel->buscarPorId($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($transportadora ?: []);
        exit;
    }

    /**
     * 🔹 Salvar Transportadora (novo ou edição)
     * POST /transportadora/salvar
     */
    public function salvarTransportadora() {
        $transportadoraModel = new TransportadoraModel();
        $dados = $_POST;

        // Normaliza ID (aceita 'id' ou 'ID')
        $id = $dados['id'] ?? $dados['ID'] ?? null;

        // Decide se é novo ou edição
        $resultado = !empty($id)
            ? $transportadoraModel->atualizar((int)$id, $dados)
            : $transportadoraModel->inserir($dados);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $resultado['success'],
            'message' => $resultado['success']
                ? '✅ Transportadora salva com sucesso'
                : '❌ Erro ao salvar transportadora',
            'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
        ]);
        exit;
    }

	/**
	 * 🔹 Excluir Transportadora
	 * DELETE /transportadora/delete/{id}
	 */
	public function excluirTransportadora($id) {
		$transportadoraModel = new TransportadoraModel();
		$resultado = $transportadoraModel->excluirPorId($id);

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode([
			'success' => $resultado['success'],
			'message' => $resultado['success']
				? '✅ Excluído com sucesso'
				: '❌ Erro ao excluir transportadora',
			'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
		]);
		exit;
	}

    /**
     * 🔹 Reload da listagem (usado pelo botão atualizar)
     * GET /transportadora/listar  ou  GET /transportadora/reloadtransportadora
     */
    public function reloadTransportadora() {
        $transportadoraModel = new TransportadoraModel();

        $dadosTransportadoras     = $transportadoraModel->getTransportadorasAtivas();
        $definicaoCampos = $transportadoraModel->getCamposListagem();
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        $listagem = new ComponenteListagem(
            'transportadora',
            [],
            $dadosTransportadoras,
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