<?php
// app/controllers/CliForController.php
// Controller para Cliente/Fornecedor seguindo o mesmo padrão do BancoController

require_once __DIR__ . '/../models/CliForModel.php';
require_once __DIR__ . '/../views/templates/ComponenteListagem.php';
require_once __DIR__ . '/../views/templates/ComponenteFormulario.php';
require_once __DIR__ . '/PrincipalController.php'; // necessário para renderLayout

class CliForController {

    /**
     * 🔹 Tela principal de Cliente/Fornecedor (listagem + formulário)
     *    - $id opcional para carregar dados no formulário (edição)
     */
    public function frmCliFor($id = null) {
        $model = new CliForModel();

        $definicaoCampos   = $model->getCamposListagem();
        $dadosCliFor       = $model->getCliForAtivos();
        $camposFormulario  = $model->getCamposFormulario();
        $dadosFormulario   = $id ? $model->buscarPorId($id) : [];

        // 🔹 Converte para mapa associativo (campo => label)
        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        // 🔹 Componentes (mesmo padrão do Banco)
        $listagem   = new ComponenteListagem('clifor', [], $dadosCliFor, $mapaCampos, ['pageSize' => 10]);
        $formulario = new ComponenteFormulario('clifor', $camposFormulario, $dadosFormulario);

        $view_path = __DIR__ . '/../views/frmCliFor.php';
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
            $principalController->renderLayout('frmCliFor');
        }
    }

    /**
     * 🔹 Buscar Cliente/Fornecedor por ID (usado no botão Alterar)
     * GET /clifor/get/{id}
     */
    public function buscarCliFor($id) {
        $model = new CliForModel();
        $item = $model->buscarPorId($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($item ?: []);
        exit;
    }

    /**
     * 🔹 Salvar Cliente/Fornecedor (novo ou edição)
     * POST /clifor/salvar
     */
    public function salvarCliFor() {
        $model = new CliForModel();
        $dados = $_POST;

        // Normaliza ID (aceita 'id' ou 'ID')
        $id = $dados['id'] ?? $dados['ID'] ?? null;

        // Decide se é novo ou edição
        $resultado = !empty($id)
            ? $model->atualizar((int)$id, $dados)
            : $model->inserir($dados);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $resultado['success'],
            'message' => $resultado['success']
                ? '✅ Registro salvo com sucesso'
                : '❌ Erro ao salvar registro',
            'detail'  => $resultado['message']
        ]);
        exit;
    }

    /**
     * 🔹 Excluir Cliente/Fornecedor
     * DELETE /clifor/delete/{id}
     */
    public function excluirCliFor($id) {
        $model = new CliForModel();
        $resultado = $model->excluirPorId($id);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $resultado['success'],
            'message' => $resultado['success']
                ? '✅ Excluído com sucesso'
                : '❌ Erro ao excluir registro',
            'detail'  => $resultado['message']
        ]);
        exit;
    }

    /**
     * 🔹 Reload da listagem (usado pelo botão atualizar)
     * GET /clifor/listar  ou  GET /reloadCliFor
     */
    public function reloadCliFor() {
        $model = new CliForModel();

        $dadosCliFor     = $model->getCliForAtivos();
        $definicaoCampos = $model->getCamposListagem();

        $mapaCampos = [];
        foreach ($definicaoCampos as $campo) {
            $mapaCampos[$campo['Campo']] = $campo['Label'];
        }

        $listagem = new ComponenteListagem(
            'clifor',
            [],
            $dadosCliFor,
            $mapaCampos,
            ['pageSize' => 10]
        );

        $response = [
            'tbody'      => $listagem->renderTbodyOnly(),
            'pagination' => $listagem->renderPagination()
        ];

        header('Content-Type: application/json; charset=utf-8');
        error_log("reloadCliFor tbody length=" . strlen($response['tbody']));
        error_log("reloadCliFor pagination length=" . strlen($response['pagination']));

        echo json_encode($response);
        exit;
    }
}
?>