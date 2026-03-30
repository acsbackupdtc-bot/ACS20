<?php
// app/controllers/EstadoController.php

require_once __DIR__ . '/../models/EstadoModel.php';
require_once __DIR__ . '/../views/templates/ComponenteListagem.php';
require_once __DIR__ . '/../views/templates/ComponenteFormulario.php';
require_once __DIR__ . '/PrincipalController.php'; // necessário para renderLayout

class EstadoController {
    
    /**
     * 🔹 Tela principal de Estados (listagem + formulário)
     */
    public function frmEstado($id = null) {
        $estadoModel = new EstadoModel();

        $definicaoCampos  = $estadoModel->getCamposListagem();
        $dadosEstados     = $estadoModel->getEstadosAtivos();
        $camposFormulario = $estadoModel->getCamposFormulario();
        $dadosFormulario  = $id ? $estadoModel->buscarPorId($id) : [];

        // 🔹 Converte para mapa associativo
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        // 🔹 Componentes
        $listagem   = new ComponenteListagem('estado', [], $dadosEstados, $mapaCampos, ['pageSize' => 10]);
        $formulario = new ComponenteFormulario('estado', $camposFormulario, $dadosFormulario);

        $view_path = __DIR__ . '/../views/frmEstado.php';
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
            $principalController->renderLayout('frmestado');
        }
    }

    /**
     * 🔹 Buscar Estado por ID (usado no botão Alterar)
     * GET /estado/{id}
     */
    public function buscarEstado($id) {
        $estadoModel = new EstadoModel();
        $estado = $estadoModel->buscarPorId($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($estado ?: []);
        exit;
    }

    /**
     * 🔹 Salvar Estado (novo ou edição)
     * POST /estado/salvar
     */
    public function salvarEstado() {
        $estadoModel = new EstadoModel();
        $dados = $_POST;

        // Normaliza ID (aceita 'id' ou 'ID')
        $id = $dados['id'] ?? $dados['ID'] ?? null;

        // Decide se é novo ou edição
        $resultado = !empty($id)
            ? $estadoModel->atualizar((int)$id, $dados)
            : $estadoModel->inserir($dados);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $resultado['success'],
            'message' => $resultado['success']
                ? '✅ Estado salvo com sucesso'
                : '❌ Erro ao salvar estado',
            'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
        ]);
        exit;
    }

	/**
	 * 🔹 Excluir Estado
	 * DELETE /estado/delete/{id}
	 */
	public function excluirEstado($id) {
		$estadoModel = new EstadoModel();
		$resultado = $estadoModel->excluirPorId($id);

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode([
			'success' => $resultado['success'],
			'message' => $resultado['success']
				? '✅ Excluído com sucesso'
				: '❌ Erro ao excluir estado',
			'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
		]);
		exit;
	}

    /**
     * 🔹 Reload da listagem (usado pelo botão atualizar)
     * GET /estado/listar  ou  GET /estado/reloadEstado
     */
    public function reloadEstado() {
        $estadoModel = new EstadoModel();

        $dadosEstados     = $estadoModel->getEstadosAtivos();
        $definicaoCampos = $estadoModel->getCamposListagem();

        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        $listagem = new ComponenteListagem(
            'estado',
            [],
            $dadosEstados,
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