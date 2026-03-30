<?php
// app/controllers/PrincipalController.php
// Reescrito para incluir suporte a CliFor (Cliente/Fornecedor) seguindo o mesmo padrão de frmBanco e frmSistema

// ==========================================================
// DEPENDÊNCIAS
// ==========================================================
require_once __DIR__ . '/../models/MenuModel.php';
require_once __DIR__ . '/../helpers/MenuHelper.php';
require_once __DIR__ . '/LoginController.php';
require_once __DIR__ . '/BancoController.php';   // ✅ Importa o BancoController
require_once __DIR__ . '/CentroCustoController.php';   // ✅ Importa o CentroCustoController
require_once __DIR__ . '/FormaPagtoController.php';  // ✅ Importa o FormaPagtoController (Forma de Pagamento)
require_once __DIR__ . '/CliForController.php';  // ✅ Importa o CliForController (Cliente/Fornecedor)
require_once __DIR__ . '/FormulaController.php';  // ✅ Importa o FormulaController (Formula)
require_once __DIR__ . '/MoedaController.php';  // ✅ Importa o MoedaController (Moeda)
require_once __DIR__ . '/MunicipioController.php';  // ✅ Importa o MunicipioController (Municipio)
require_once __DIR__ . '/PaisController.php';  // ✅ Importa o PaisController (paises)
require_once __DIR__ . '/EstadoController.php';  // ✅ Importa o EstadoController (estados)
require_once __DIR__ . '/TransportadoraController.php';  // ✅ Importa o TransportadoraController (transportadoras)

class PrincipalController {

    /**
     * Carrega a página principal (layout) e o conteúdo inicial (dashboard).
     */
    public function index(string $view_name = 'home_dashboard') {
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            error_log("❌ Erro: usuário não autenticado em index()");
            header('Location: http://acs.local/'); 
            exit;
        }
        $this->renderLayout($view_name);
    }
    
    /**
     * Carrega apenas um fragmento de view via AJAX.
     */
    public function ajaxView(string $view_name) {
        if ($this->isAjax()) {
            if (!LoginController::checkAuthCookie()) {
                error_log("❌ Erro: sessão expirada em ajaxView()");
                http_response_code(401);
                echo "Sessão expirada.";
                return;
            }
            $view_path = __DIR__ . "/../views/{$view_name}.php";
            if (file_exists($view_path)) {
                require_once $view_path;
            } else {
                error_log("❌ Erro: view não encontrada em ajaxView(): {$view_name}");
                http_response_code(404);
                echo "View não encontrada: {$view_name}";
            }
        } else {
            error_log("❌ Erro: acesso proibido em ajaxView() sem AJAX");
            http_response_code(403);
            echo "Acesso Proibido.";
        }
    }

    /**
     * 🔥 Rota: Formulário de Bancos
     * Trata AJAX e acesso direto separadamente.
     */
    public function frmBanco() {
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            if ($this->isAjax()) {
                error_log("❌ Erro: sessão expirada em frmBanco() (AJAX)");
                http_response_code(401);
                echo "Sessão expirada.";
            } else {
                error_log("❌ Erro: sessão expirada em frmBanco() (Direto)");
                header('Location: http://acs.local/');
            }
            exit;
        }

        $isAjax = $this->isAjax();
        $bancoController = new BancoController();

        if ($isAjax) {
            return $bancoController->frmBanco();
        } else {
            $this->renderLayout('frmbanco');
        }
    }

    /**
     * 🔥 Rota: Formulário de Bancos
     * Trata AJAX e acesso direto separadamente.
     */
    public function frmTransportadora() {
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            if ($this->isAjax()) {
                error_log("❌ Erro: sessão expirada em frmTransportadora() (AJAX)");
                http_response_code(401);
                echo "Sessão expirada.";
            } else {
                error_log("❌ Erro: sessão expirada em frmTransportadora() (Direto)");
                header('Location: http://acs.local/');
            }
            exit;
        }

        $isAjax = $this->isAjax();
        $transportadoraController = new TransportadoraController();

        if ($isAjax) {
            return $transportadoraController->frmTransportadora();
        } else {
            $this->renderLayout('frmtransportadora');
        }
    }

    /**
     * 🔥 Rota: Formulário de PAises
     * Trata AJAX e acesso direto separadamente.
     */
    public function frmPais() {
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            if ($this->isAjax()) {
                error_log("❌ Erro: sessão expirada em frmPais() (AJAX)");
                http_response_code(401);
                echo "Sessão expirada.";
            } else {
                error_log("❌ Erro: sessão expirada em frmPais() (Direto)");
                header('Location: http://acs.local/');
            }
            exit;
        }

        $isAjax = $this->isAjax();
        $paisController = new PaisController();

        if ($isAjax) {
            return $paisController->frmPais();
        } else {
            $this->renderLayout('frmpais');
        }
    }


    /**
     * 🔥 Rota: Formulário de PAises
     * Trata AJAX e acesso direto separadamente.
     */
    public function frmEstado() {
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            if ($this->isAjax()) {
                error_log("❌ Erro: sessão expirada em frmEstado() (AJAX)");
                http_response_code(401);
                echo "Sessão expirada.";
            } else {
                error_log("❌ Erro: sessão expirada em frmEstado() (Direto)");
                header('Location: http://acs.local/');
            }
            exit;
        }

        $isAjax = $this->isAjax();
        $estadoController = new EstadoController();

        if ($isAjax) {
            return $estadoController->frmEstado();
        } else {
            $this->renderLayout('frmestado');
        }
    }

    /**
     * 🔥 Rota: Formulário de Municipio
     * Trata AJAX e acesso direto separadamente.
     */
    public function frmMunicipio() {
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            if ($this->isAjax()) {
                error_log("❌ Erro: sessão expirada em frmMunicipio() (AJAX)");
                http_response_code(401);
                echo "Sessão expirada.";
            } else {
                error_log("❌ Erro: sessão expirada em frmMunicipio() (Direto)");
                header('Location: http://acs.local/');
            }
            exit;
        }

        $isAjax = $this->isAjax();
        $municipioController = new MunicipioController();

        if ($isAjax) {
            return $municipioController->frmMunicipio();
        } else {
            $this->renderLayout('frmmunicipio');
        }
    }

    /**
     * 🔥 Rota: Formulário de Moedas
     * Trata AJAX e acesso direto separadamente.
     */
    public function frmMoeda() {
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            if ($this->isAjax()) {
                error_log("❌ Erro: sessão expirada em frmMoeda() (AJAX)");
                http_response_code(401);
                echo "Sessão expirada.";
            } else {
                error_log("❌ Erro: sessão expirada em frmMoeda() (Direto)");
                header('Location: http://acs.local/');
            }
            exit;
        }

        $isAjax = $this->isAjax();
        $moedaController = new MoedaController();

        if ($isAjax) {
            return $moedaController->frmMoeda();
        } else {
            $this->renderLayout('frmmoeda');
        }
    }


    /**
     * 🔥 Rota: Formulário de formulas
     * Trata AJAX e acesso direto separadamente.
     */
    public function frmFormula() {
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            if ($this->isAjax()) {
                error_log("❌ Erro: sessão expirada em frmFormula() (AJAX)");
                http_response_code(401);
                echo "Sessão expirada.";
            } else {
                error_log("❌ Erro: sessão expirada em frmFormula() (Direto)");
                header('Location: http://acs.local/');
            }
            exit;
        }

        $isAjax = $this->isAjax();
        $formulaController = new FormulaController();

        if ($isAjax) {
            return $formulaController->frmFormula();
        } else {
            $this->renderLayout('frmFormula');
        }
    }


    /**
     * 🔥 Rota: Formulário de Formas de Pagamento
     * Trata AJAX e acesso direto separadamente.
     */
    public function frmFormaPagto() {
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            if ($this->isAjax()) {
                error_log("❌ Erro: sessão expirada em frmFormaPagto() (AJAX)");
                http_response_code(401);
                echo "Sessão expirada.";
            } else {
                error_log("❌ Erro: sessão expirada em frmFormaPagto() (Direto)");
                header('Location: http://acs.local/');
            }
            exit;
        }

        $isAjax = $this->isAjax();
        $formaPagtoController = new FormaPagtoController();

        if ($isAjax) {
            return $formaPagtoController->frmFormaPagto();
        } else {
            $this->renderLayout('frmFormaPagto');
        }
    }

    /**
     * 🔥 Rota: Formulário de Centro Custo
     * Trata AJAX e acesso direto separadamente.
     */
    public function frmCCusto() {
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            if ($this->isAjax()) {
                error_log("❌ Erro: sessão expirada em frmCCusto() (AJAX)");
                http_response_code(401);
                echo "Sessão expirada.";
            } else {
                error_log("❌ Erro: sessão expirada em frmCCusto() (Direto)");
                header('Location: http://acs.local/');
            }
            exit;
        }

        $isAjax = $this->isAjax();
        $centroCustoController = new CentroCustoController();

        if ($isAjax) {
            return $centroCustoController->frmCCusto();
        } else {
            $this->renderLayout('frmccusto');
        }
    }

    /**
     * 🔥 Rota: Formulário Cliente/Fornecedor
     * - Se for AJAX, delega ou inclui apenas o fragmento
     * - Se for acesso direto, renderiza o layout completo
     */
    public function frmCliFor()
    {
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            if ($this->isAjax()) {
                error_log("❌ Erro: sessão expirada em frmCliFor() (AJAX)");
                http_response_code(401);
                echo "Sessão expirada.";
            } else {
                error_log("❌ Erro: sessão expirada em frmCliFor() (Direto)");
                header('Location: http://acs.local/');
            }
            exit;
        }

        $isAjax = $this->isAjax();
        // Se você centraliza a lógica AJAX no controller dedicado, delegue:
        $cliForController = new CliForController();

        if ($isAjax) {
            // Delegar para o controller dedicado (espera-se que retorne o fragmento)
            if (method_exists($cliForController, 'frmCliFor')) {
                return $cliForController->frmCliFor();
            }

            // Fallback: incluir a view diretamente se o método não existir
            $view_path = __DIR__ . "/../views/frmCliFor.php";
            if (file_exists($view_path)) {
                require_once $view_path;
            } else {
                error_log("❌ Erro: arquivo frmCliFor.php não encontrado");
                http_response_code(404);
                echo "Formulário Cliente/Fornecedor não encontrado.";
            }
        } else {
            // Acesso direto via navegador: renderiza layout completo
            $this->renderLayout('frmCliFor');
        }
    }

    /**
     * 🔥 Rota: Formulário de Sistema
     */
    public function frmSistema() {
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            if ($this->isAjax()) {
                error_log("❌ Erro: sessão expirada em frmSistema() (AJAX)");
                http_response_code(401);
                echo "Sessão expirada.";
            } else {
                error_log("❌ Erro: sessão expirada em frmSistema() (Direto)");
                header('Location: http://acs.local/');
            }
            exit;
        }

        $view_path = __DIR__ . "/../views/frmSistema.php";
        $isAjax = $this->isAjax();

        if ($isAjax) {
            if (file_exists($view_path)) {
                require_once $view_path;
            } else {
                error_log("❌ Erro: arquivo frmSistema.php não encontrado");
                http_response_code(404);
                echo "Formulário de Sistema não encontrado.";
            }
        } else {
            $this->renderLayout('frmSistema');
        }
    }

    /**
     * Verifica se a requisição é AJAX (X-Requested-With)
     */
    private function isAjax() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) 
               && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    }

    /**
     * Carrega o layout principal com o conteúdo da view.
     */
    public function renderLayout(string $view_name = 'home_dashboard') {
        $usuario_logado = $_COOKIE['user_name'] ?? 'Usuário ACS';
        $logout_url = 'http://acs.local/logout'; 
        
        $activeModule = '';
        if (isset($_COOKIE['modulo_usuario'])) {
            $modulesString = $_COOKIE['modulo_usuario'];
            $userModules = explode(';', $modulesString);
            $activeModule = trim($userModules[0]); 
        }
        
        $menuModel = new MenuModel();
        $raw_db_data = !empty($activeModule) ? $menuModel->getMenuData($activeModule) : [];
        $menu_items = MenuHelper::buildMenuArray($raw_db_data);

        ob_start();
        $view_path = __DIR__ . "/../views/{$view_name}.php";
        if (file_exists($view_path)) {
            require_once $view_path;
        } else {
            error_log("❌ Erro: view {$view_name}.php não encontrada em renderLayout()");
            require_once __DIR__ . '/../views/404_view.php'; 
        }
        $conteudo_principal = ob_get_clean();

        $conteudo_principal = '
        <div id="tab-' . $view_name . '" class="tab-page active">
            ' . $conteudo_principal . '
        </div>';

        // ✅ Inicializa $registros para evitar warning
        $registros = []; // ou buscar de um model, ex.: UsuarioModel::getConectados()

        require_once __DIR__ . '/../views/principal.php';
    }
}
?>