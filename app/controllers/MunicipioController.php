<?php
// app/controllers/MunicipioController.php

require_once __DIR__ . '/../models/MunicipioModel.php';
require_once __DIR__ . '/../views/templates/ComponenteListagem.php';
require_once __DIR__ . '/../views/templates/ComponenteFormulario.php';
require_once __DIR__ . '/PrincipalController.php'; // necessário para renderLayout

class MunicipioController {
    
    /**
     * 🔹 Tela principal de Municipios (listagem + formulário)
     */
    public function frmMunicipio($id = null) {
        $municipioModel = new MunicipioModel();

        $definicaoCampos  = $municipioModel->getCamposListagem();
        $dadosMunicipios      = $municipioModel->getMunicipiosAtivos();
        $camposFormulario = $municipioModel->getCamposFormulario();
        $dadosFormulario  = $id ? $municipioModel->buscarPorId($id) : [];

        // 🔹 Converte para mapa associativo
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        // 🔹 Componentes
        $listagem   = new ComponenteListagem('municipio', [], $dadosMunicipios, $mapaCampos, ['pageSize' => 10]);
        $formulario = new ComponenteFormulario('municipio', $camposFormulario, $dadosFormulario);

        $view_path = __DIR__ . '/../views/frmMunicipio.php';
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
            $principalController->renderLayout('frmmunicipio');
        }
    }

    /**
     * 🔹 Buscar Municipio por ID (usado no botão Alterar)
     * GET /municipio/{id}
     */
    public function buscarMunicipio($id) {
        $municipioModel = new MunicipioModel();
        $municipio = $municipioModel->buscarPorId($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($municipio ?: []);
        exit;
    }

    /**
     * 🔹 Salvar Municipio (novo ou edição)
     * POST /municipio/salvar
     */
    public function salvarMunicipio() {
        $municipioModel = new MunicipioModel();
        $dados = $_POST;

        // Normaliza ID (aceita 'id' ou 'ID')
        $id = $dados['id'] ?? $dados['ID'] ?? null;

        // Decide se é novo ou edição
        $resultado = !empty($id)
            ? $municipioModel->atualizar((int)$id, $dados)
            : $municipioModel->inserir($dados);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $resultado['success'],
            'message' => $resultado['success']
                ? '✅ Municipio salvo com sucesso'
                : '❌ Erro ao salvar municipio',
            'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
        ]);
        exit;
    }

	/**
	 * 🔹 Excluir Municipio
	 * DELETE /municipio/delete/{id}
	 */
	public function excluirMunicipio($id) {
		$municipioModel = new MunicipioModel();
		$resultado = $municipioModel->excluirPorId($id);

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode([
			'success' => $resultado['success'],
			'message' => $resultado['success']
				? '✅ Excluído com sucesso'
				: '❌ Erro ao excluir municipio',
			'detail'  => $resultado['message'] // 🔹 detalhe do erro ou vazio
		]);
		exit;
	}

    /**
     * 🔹 Reload da listagem (usado pelo botão atualizar)
     * GET /municipio/listar  ou  GET /municipio/reloadMunicipio
     */
    public function reloadMunicipio() {
        $municipioModel = new MunicipioModel();

        $dadosMunicipios     = $municipioModel->getMunicipiosAtivos();
        $definicaoCampos = $municipioModel->getCamposListagem();

        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        $listagem = new ComponenteListagem(
            'municipio',
            [],
            $dadosMunicipios,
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