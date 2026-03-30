<?php
// public/index.php - Ponto de Entrada Único (Roteador)
// Arquivo reescrito para incluir rotas e padrão de tratamento para CliFor (Cliente/Fornecedor)

// ==========================================================
// 1. CONFIGURAÇÃO DO AMBIENTE (LOGS)
// ==========================================================
define('LOG_FILE', __DIR__ . '/../app/logs/app_error.log');
ini_set('display_errors', 'Off');
ini_set('log_errors', 'On');
ini_set('error_log', LOG_FILE);
error_reporting(E_ALL);

// ==========================================================
// 2. INCLUSÃO DE CLASSES ESSENCIAIS
//    - Adicione aqui todos os controllers, models e helpers
//    - Use require_once com __DIR__ para caminhos robustos
// ==========================================================
require_once __DIR__ . '/../app/config/Database.php';

require_once __DIR__ . '/../app/controllers/LoginController.php';
require_once __DIR__ . '/../app/controllers/PrincipalController.php';
require_once __DIR__ . '/../app/controllers/ModuloController.php';
require_once __DIR__ . '/../app/controllers/BancoController.php';   // ✅ Banco
require_once __DIR__ . '/../app/controllers/CentroCustoController.php';   // ✅ Centro Custo
require_once __DIR__ . '/../app/controllers/SistemaController.php'; // ✅ Sistema
require_once __DIR__ . '/../app/controllers/FormaPagtoController.php'; // ✅ Forma de Pagamento
require_once __DIR__ . '/../app/controllers/FormulaController.php'; // ✅ Formula
require_once __DIR__ . '/../app/controllers/MoedaController.php'; // ✅ Moeda
require_once __DIR__ . '/../app/controllers/MunicipioController.php'; // ✅ Municipio
require_once __DIR__ . '/../app/controllers/PaisController.php'; // ✅ Pais
require_once __DIR__ . '/../app/controllers/EstadoController.php'; // ✅ Estado
require_once __DIR__ . '/../app/controllers/TransportadoraController.php'; // ✅ Transportadora

// ==========================================================
// 2.1 Inclusão do novo controller CliFor (Cliente/Fornecedor)
// ==========================================================
require_once __DIR__ . '/../app/controllers/CliForController.php'; // ✅ CliFor

// ==========================================================
// 3. ROTEAMENTO
//    - O roteador usa a primeira parte da URI como "route"
//    - Para rotas REST/CRUD, usamos $uri_parts para sub-rotas/ids
// ==========================================================
$uri = trim($_SERVER['REQUEST_URI'], '/');
$uri_parts = explode('/', $uri);
$route = $uri_parts[0];

$loginController = new LoginController();

switch ($route) {
    // ==========================================================
    // ROTA RAIZ / LOGIN
    // ==========================================================
    case '':
        if (LoginController::checkAuthCookie()) {
            header('Location: http://acs.local/dashboard');
            exit;
        }
        $loginController->mostrarLogin();
        break;

    case 'processar_login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $loginController->processarLogin();
        } else {
            error_log("❌ Erro: acesso inválido em processar_login (não-POST)");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'dashboard':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $principalController = new PrincipalController();
            $principalController->index();
        } else {
            error_log("❌ Erro: acesso ao dashboard sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    // ==========================================================
    // ROTAS PARA BANCO (form + reload + CRUD JSON)
    // ==========================================================
    case 'frmbanco':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $principalController = new PrincipalController();
            if (method_exists($principalController, 'frmBanco')) {
                $principalController->frmBanco();
            } else {
                error_log("❌ Erro: método frmBanco() NÃO encontrado no PrincipalController");
            }
        } else {
            error_log("❌ Erro: acesso a frmbanco sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'reloadBanco':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $bancoController = new BancoController();
            $bancoController->reloadBanco(); // retorna só o fragmento (ex.: <tbody>)
        } else {
            error_log("❌ Erro: acesso a reloadBanco sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'banco':
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            error_log("❌ Erro: acesso a banco sem autenticação");
            http_response_code(403);
            echo json_encode(['erro' => 'Acesso não autorizado']);
            exit;
        }

        $bancoController = new BancoController();
        $acao = $uri_parts[1] ?? null;
        $id   = $uri_parts[2] ?? null;

        // Buscar por ID (GET /banco/get/{id})
        if ($acao === 'get' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $bancoController->buscarBanco($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Salvar (POST /banco/salvar)
        if ($acao === 'salvar') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $bancoController->salvarBanco();
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Excluir (DELETE /banco/delete/{id})
        if ($acao === 'delete' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                $bancoController->excluirBanco($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        break;

    // ==========================================================
    // ROTAS PARA transportadora (form + reload + CRUD JSON)
    // ==========================================================
    case 'frmTransportadora':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $principalController = new PrincipalController();
            if (method_exists($principalController, 'frmTransportadora')) {
                $principalController->frmTransportadora();
            } else {
                error_log("❌ Erro: método frmTransportadora() NÃO encontrado no PrincipalController");
            }
        } else {
            error_log("❌ Erro: acesso a frmtransportadora sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'reloadTransportadora':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $transportadoraController = new TransportadoraController();
            $transportadoraController->reloadTransportadora(); // retorna só o fragmento (ex.: <tbody>)
        } else {
            error_log("❌ Erro: acesso a reloadTransportadora sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'transportadora':
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            error_log("❌ Erro: acesso a transportadora sem autenticação");
            http_response_code(403);
            echo json_encode(['erro' => 'Acesso não autorizado']);
            exit;
        }

        $transportadoraController = new TransportadoraController();
        $acao = $uri_parts[1] ?? null;
        $id   = $uri_parts[2] ?? null;

        // Buscar por ID (GET /transportadora/get/{id})
        if ($acao === 'get' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $transportadoraController->buscarTransportadora($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Salvar (POST /transportadora/salvar)
        if ($acao === 'salvar') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $transportadoraController->salvarTransportadora();
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Excluir (DELETE /transportadora/delete/{id})
        if ($acao === 'delete' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                $transportadoraController->excluirTransportadora($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        break;

    // ==========================================================
    // ROTAS PARA ESTADO (form + reload + CRUD JSON)
    // ==========================================================
    case 'frmEstado':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $principalController = new PrincipalController();
            if (method_exists($principalController, 'frmEstado')) {
                $principalController->frmEstado();
            } else {
                error_log("❌ Erro: método frmEstado() NÃO encontrado no PrincipalController");
            }
        } else {
            error_log("❌ Erro: acesso a frmestado sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'reloadEstado':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $estadoController = new EstadoController();
            $estadoController->reloadEstado(); // retorna só o fragmento (ex.: <tbody>)
        } else {
            error_log("❌ Erro: acesso a reloadEstado sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'estado':
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            error_log("❌ Erro: acesso a estado sem autenticação");
            http_response_code(403);
            echo json_encode(['erro' => 'Acesso não autorizado']);
            exit;
        }

        $estadoController = new EstadoController();
        $acao = $uri_parts[1] ?? null;
        $id   = $uri_parts[2] ?? null;

        // Buscar por ID (GET /estado/get/{id})
        if ($acao === 'get' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $estadoController->buscarEstado($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Salvar (POST /estado/salvar)
        if ($acao === 'salvar') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $estadoController->salvarEstado();
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Excluir (DELETE /estado/delete/{id})
        if ($acao === 'delete' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                $estadoController->excluirEstado($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        break;

    // ==========================================================
    // ROTAS PARA Pais (form + reload + CRUD JSON)
    // ==========================================================
    case 'frmPais':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $principalController = new PrincipalController();
            if (method_exists($principalController, 'frmPais')) {
                $principalController->frmPais();
            } else {
                error_log("❌ Erro: método frmPais() NÃO encontrado no PrincipalController");
            }
        } else {
            error_log("❌ Erro: acesso a frmpais sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'reloadPais':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $paisController = new PaisController();
            $paisController->reloadPais(); // retorna só o fragmento (ex.: <tbody>)
        } else {
            error_log("❌ Erro: acesso a reloadPais sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'pais':
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            error_log("❌ Erro: acesso a pais sem autenticação");
            http_response_code(403);
            echo json_encode(['erro' => 'Acesso não autorizado']);
            exit;
        }

        $paisController = new PaisController();
        $acao = $uri_parts[1] ?? null;
        $id   = $uri_parts[2] ?? null;

        // Buscar por ID (GET /pais/get/{id})
        if ($acao === 'get' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $paisController->buscarPais($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Salvar (POST /pais/salvar)
        if ($acao === 'salvar') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $paisController->salvarPais();
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Excluir (DELETE /pais/delete/{id})
        if ($acao === 'delete' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                $paisController->excluirPais($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        break;

    // ==========================================================
    // ROTAS PARA MUNICIPIO (form + reload + CRUD JSON)
    // ==========================================================
    case 'frmMunicipio':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $principalController = new PrincipalController();
            if (method_exists($principalController, 'frmMunicipio')) {
                $principalController->frmMunicipio();
            } else {
                error_log("❌ Erro: método frmMunicipio() NÃO encontrado no PrincipalController");
            }
        } else {
            error_log("❌ Erro: acesso a frmmunicipio sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'reloadMunicipio':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $municipioController = new MunicipioController();
            $municipioController->reloadMunicipio(); // retorna só o fragmento (ex.: <tbody>)
        } else {
            error_log("❌ Erro: acesso a reloadMunicipio sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'municipio':
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            error_log("❌ Erro: acesso a municipio sem autenticação");
            http_response_code(403);
            echo json_encode(['erro' => 'Acesso não autorizado']);
            exit;
        }

        $municipioController = new MunicipioController();
        $acao = $uri_parts[1] ?? null;
        $id   = $uri_parts[2] ?? null;

        // Buscar por ID (GET /municipio/get/{id})
        if ($acao === 'get' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $municipioController->buscarMunicipio($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Salvar (POST /municipio/salvar)
        if ($acao === 'salvar') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $municipioController->salvarMunicipio();
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Excluir (DELETE /municipio/delete/{id})
        if ($acao === 'delete' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                $municipioController->excluirMunicipio($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        break;    

    // ==========================================================
    // ROTAS PARA MOEDA (form + reload + CRUD JSON)
    // ==========================================================
    case 'frmMoeda':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $principalController = new PrincipalController();
            if (method_exists($principalController, 'frmMoeda')) {
                $principalController->frmMoeda();
            } else {
                error_log("❌ Erro: método frmMoeda() NÃO encontrado no PrincipalController");
            }
        } else {
            error_log("❌ Erro: acesso a frmMoeda sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'reloadMoeda':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $moedaController = new MoedaController();
            $moedaController->reloadMoeda(); // retorna só o fragmento (ex.: <tbody>)
        } else {
            error_log("❌ Erro: acesso a reloadMoeda sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'moeda':
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            error_log("❌ Erro: acesso a moeda sem autenticação");
            http_response_code(403);
            echo json_encode(['erro' => 'Acesso não autorizado']);
            exit;
        }

        $moedaController = new MoedaController();
        $acao = $uri_parts[1] ?? null;
        $id   = $uri_parts[2] ?? null;

        // Buscar por ID (GET /moeda/get/{id})
        if ($acao === 'get' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $moedaController->buscarMoeda($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Salvar (POST /moeda/salvar)
        if ($acao === 'salvar') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $moedaController->salvarMoeda();
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Excluir (DELETE /moeda/delete/{id})
        if ($acao === 'delete' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                $moedaController->excluirMoeda($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        break;


    // ==========================================================
    // ROTAS PARA CENTRO DE CUSTO (form + reload + CRUD JSON)
    // ==========================================================
    case 'frmccusto':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {     
            $principalController = new PrincipalController();
            if (method_exists($principalController, 'frmCCusto')) {
                $principalController->frmCCusto();
            } else {
                error_log("❌ Erro: método frmCCusto() NÃO encontrado no PrincipalController");
            }
        } else {
            error_log("❌ Erro: acesso a frmCCusto sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'reloadCentroCusto':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $centroCustoController = new CentroCustoController();
            $centroCustoController->reloadCentroCusto(); // retorna só o fragmento (ex.: <tbody>)
        } else {
            error_log("❌ Erro: acesso a reloadCentroCusto sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'centroCusto':
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            error_log("❌ Erro: acesso a centroCusto sem autenticação");
            http_response_code(403);
            echo json_encode(['erro' => 'Acesso não autorizado']);
            exit;
        }

        $centroCustoController = new CentroCustoController();
        $acao = $uri_parts[1] ?? null;
        $id   = $uri_parts[2] ?? null;

        // Buscar por ID (GET /centroCusto/get/{id})
        if ($acao === 'get' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $centroCustoController->buscarCentroCusto($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Salvar (POST /banco/salvar)
        if ($acao === 'salvar') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $centroCustoController->salvarCentroCusto();
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Excluir (DELETE /banco/delete/{id})
        if ($acao === 'delete' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                $centroCustoController->excluirCentroCusto($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        break;

    // ==========================================================
    // ROTAS PARA formula (form + reload + CRUD JSON)
    // ==========================================================
    case 'frmFormula':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {     
            $principalController = new PrincipalController();
            if (method_exists($principalController, 'frmFormula')) {
                $principalController->frmFormula();
            } else {
                error_log("❌ Erro: método frmFormula() NÃO encontrado no PrincipalController");
            }
        } else {
            error_log("❌ Erro: acesso a frmFormula sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'reloadFormula':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $formulaController = new FormulaController();
            $formulaController->reloadFormula(); // retorna só o fragmento (ex.: <tbody>)
        } else {
            error_log("❌ Erro: acesso a reloadFormula sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'formula':
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            error_log("❌ Erro: acesso a formula sem autenticação");
            http_response_code(403);
            echo json_encode(['erro' => 'Acesso não autorizado']);
            exit;
        }

        $formulaController = new FormulaController();
        $acao = $uri_parts[1] ?? null;
        $id   = $uri_parts[2] ?? null;

        // Buscar por ID (GET /centroCusto/get/{id})
        if ($acao === 'get' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $formulaController->buscarFormula($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Salvar (POST /formula/salvar)
        if ($acao === 'salvar') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $formulaController->salvarFormula();
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Excluir (DELETE /formula/delete/{id})
        if ($acao === 'delete' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                $formulaController->excluirFormula($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        break;

    // ==========================================================
    // ROTAS PARA FORMA PAGTO(form + reload + CRUD JSON)
    // ==========================================================
    case 'frmFormaPagto':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {     
            $principalController = new PrincipalController();
            if (method_exists($principalController, 'frmFormaPagto')) {
                $principalController->frmFormaPagto();
            } else {
                error_log("❌ Erro: método frmFormaPagto() NÃO encontrado no PrincipalController");
            }
        } else {
            error_log("❌ Erro: acesso a frmFormaPagto sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'reloadFormaPagto':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $formaPagtoController = new FormaPagtoController();
            $formaPagtoController->reloadFormaPagto(); // retorna só o fragmento (ex.: <tbody>)
        } else {
            error_log("❌ Erro: acesso a reloadFormaPagto sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'formaPagto':
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            error_log("❌ Erro: acesso a pagto sem autenticação");
            http_response_code(403);
            echo json_encode(['erro' => 'Acesso não autorizado']);
            exit;
        }

        $formaPagtoController = new FormaPagtoController();
        $acao = $uri_parts[1] ?? null;
        $id   = $uri_parts[2] ?? null;

        // Buscar por ID (GET /formaPagto/get/{id})
        if ($acao === 'get' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $formaPagtoController->buscarFormaPagto($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Salvar (POST /Pagto/salvar)
        if ($acao === 'salvar') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $formaPagtoController->salvarFormaPagto();
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Excluir (DELETE /pagto/delete/{id})
        if ($acao === 'delete' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                $formaPagtoController->excluirFormaPagto($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        break;

    // ==========================================================
    // ROTAS PARA SISTEMA
    // ==========================================================
    case 'frmSistema':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $sistemaController = new SistemaController();
            if (method_exists($sistemaController, 'frmSistema')) {
                $sistemaController->frmSistema();
            } else {
                error_log("❌ Erro: método frmSistema() NÃO encontrado no SistemaController");
            }
        } else {
            error_log("❌ Erro: acesso a frmSistema sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    // ==========================================================
    // ROTAS PARA CLI/FOR (Cliente/Fornecedor) - NOVAS
    // ==========================================================
	case 'frmCliFor':
		$user_id = LoginController::checkAuthCookie();
		if ($user_id) {
			// Se tiver um ID na URL (ex: /frmCliFor/123), usa para edição
			$id = isset($uri_parts[1]) && is_numeric($uri_parts[1]) ? $uri_parts[1] : null;
			
			$cliForController = new CliForController();
			$cliForController->frmCliFor($id);
		} else {
			error_log("❌ Erro: acesso a frmCliFor sem autenticação");
			header('Location: http://acs.local/');
			exit;
		}
		break;

    case 'reloadCliFor':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id) {
            $cliForController = new CliForController();
            $cliForController->reloadCliFor(); // deve retornar só o fragmento (ex.: <tbody>)
        } else {
            error_log("❌ Erro: acesso a reloadCliFor sem autenticação");
            header('Location: http://acs.local/');
            exit;
        }
        break;

    case 'clifor':
        $user_id = LoginController::checkAuthCookie();
        if (!$user_id) {
            error_log("❌ Erro: acesso a clifor sem autenticação");
            http_response_code(403);
            echo json_encode(['erro' => 'Acesso não autorizado']);
            exit;
        }

        $cliForController = new CliForController();
        $acao = $uri_parts[1] ?? null;
        $id   = $uri_parts[2] ?? null;

        // Buscar por ID (GET /clifor/get/{id})
        if ($acao === 'get' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $cliForController->buscarCliFor($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Salvar (POST /clifor/salvar)
        if ($acao === 'salvar') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $cliForController->salvarCliFor();
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        // Excluir (DELETE /clifor/delete/{id})
        if ($acao === 'delete' && $id) {
            if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
                $cliForController->excluirCliFor($id);
            } else {
                http_response_code(405);
                echo json_encode(['erro' => 'Método não permitido']);
            }
            exit;
        }

        break;

    // ==========================================================
    // ROTA PARA TROCA DE MÓDULOS
    // ==========================================================
    case 'trocar-modulo':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $moduloController = new ModuloController();
            $moduloController->trocarModulo();
        } else {
            error_log("❌ Erro: acesso inválido em trocar-modulo");
            http_response_code(403);
            echo json_encode(['sucesso' => false, 'erro' => 'Acesso não autorizado']);
        }
        exit;
        break;

    case 'modulos-disponiveis':
        $user_id = LoginController::checkAuthCookie();
        if ($user_id && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $moduloController = new ModuloController();
            $moduloController->getModulosDisponiveis();
        } else {
            error_log("❌ Erro: acesso inválido em modulos-disponiveis");
            http_response_code(403);
            echo json_encode(['sucesso' => false, 'erro' => 'Acesso não autorizado']);
        }
        exit;
        break;

    // ==========================================================
    // LOGOUT
    // ==========================================================
    case 'logout':
        LoginController::logout();
        break;

    // ==========================================================
    // ROTA PADRÃO / 404
    //    - Se existir uma view em app/views/{route}.php, carrega via
    //      PrincipalController (ajaxView ou renderLayout)
    // ==========================================================
    default:
        $view_path = __DIR__ . "/../app/views/{$route}.php";
        if (file_exists($view_path)) {
            $user_id = LoginController::checkAuthCookie();
            if ($user_id) {
                $principalController = new PrincipalController();
                if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                    $principalController->ajaxView($route);
                } else {
                    $principalController->renderLayout($route);
                }
            } else {
                error_log("❌ Erro: acesso à rota {$route} sem autenticação");
                header('Location: http://acs.local/');
                exit;
            }
        } else {
            error_log("❌ Erro: rota {$route} não encontrada (404)");
            header("HTTP/1.0 404 Not Found");
            echo "<h1>404 Not Found</h1>";
            echo "A URL solicitada não foi encontrada neste servidor.";
            exit;
        }
        break;
}
?>