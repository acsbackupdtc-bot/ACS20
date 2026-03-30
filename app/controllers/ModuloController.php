<?php
// app/controllers/ModuloController.php

require_once __DIR__ . '/../models/MenuModel.php';
require_once __DIR__ . '/../helpers/MenuHelper.php';

class ModuloController {
    
    /**
     * Troca o módulo atual do usuário e retorna o novo menu em HTML
     */
    public function trocarModulo() {
        try {
            // Verifica se é uma requisição AJAX
            if (empty($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
                error_log("❌ Erro: trocarModulo() chamado sem AJAX");
                http_response_code(403);
                echo json_encode(['sucesso' => false, 'erro' => 'Acesso não permitido']);
                return;
            }
            
            $novo_modulo = $_POST['modulo'] ?? '';
            if (empty($novo_modulo)) {
                error_log("❌ Erro: módulo não especificado em trocarModulo()");
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'erro' => 'Módulo não especificado']);
                return;
            }
            
            // Verifica se o usuário tem acesso a este módulo
            $modulos_usuario = $_COOKIE['modulos_usuario'] ?? '';
            $modulos_array = explode(',', $modulos_usuario);
            
            if (!in_array($novo_modulo, $modulos_array)) {
                error_log("❌ Erro: acesso não permitido ao módulo '{$novo_modulo}'");
                http_response_code(403);
                echo json_encode(['sucesso' => false, 'erro' => 'Acesso não permitido a este módulo']);
                return;
            }
            
            // Atualiza o cookie do módulo (expira em 7 dias)
            $expiracao = time() + 604800;
            setcookie('modulo_usuario', $novo_modulo, $expiracao, '/', '', false, false);
            
            // Recarrega o menu para o novo módulo
            $menuModel = new MenuModel();
            $menuHelper = new MenuHelper();
            
            $dados_menu = $menuModel->getMenuData($novo_modulo);
            if (!is_array($dados_menu)) {
                error_log("❌ Erro: getMenuData() não retornou array para módulo '{$novo_modulo}'");
                $dados_menu = [];
            }
            
            $menu_estruturado = $menuHelper->buildMenuArray($dados_menu);
            $html_menu = $this->renderMenuHTML($menu_estruturado);
            
            http_response_code(200);
            echo json_encode([
                'sucesso'   => true,
                'modulo'    => $novo_modulo,
                'html_menu' => $html_menu
            ]);
        } catch (Throwable $e) {
            error_log("❌ Erro inesperado em ModuloController->trocarModulo(): " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['sucesso' => false, 'erro' => 'Erro interno do sistema']);
        }
    }
    
    /**
     * Renderiza o HTML do menu a partir da estrutura de dados
     */
    private function renderMenuHTML($menu_estruturado) {
        ob_start();
        ?>
        <ul class="navbar-nav mr-auto">
            <?php foreach ($menu_estruturado as $item): ?>
                <?php if ($item['type'] === 'link'): ?>
                    <?php $is_active = ($item['is_home'] ?? false) ? 'active' : ''; ?>
                    <li class="nav-item <?php echo $is_active; ?>">
                        <a class="nav-link js-tab-trigger" href="#" 
                           data-route="<?php echo htmlspecialchars($item['route']); ?>" 
                           data-title="<?php echo htmlspecialchars($item['title']); ?>"> 
                            <i class="fa <?php echo htmlspecialchars($item['icon']); ?>"></i> 
                            <?php echo htmlspecialchars($item['title']); ?>
                        </a>
                    </li>
                <?php elseif ($item['type'] === 'dropdown'): ?>
                    <?php $dropdown_id = 'dropdown-' . str_replace(' ', '-', strtolower($item['title'])); ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="<?php echo $dropdown_id; ?>" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa <?php echo htmlspecialchars($item['icon']); ?>"></i> 
                            <?php echo htmlspecialchars($item['title']); ?>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="<?php echo $dropdown_id; ?>">
                            <?php foreach ($item['items'] as $subItem): ?>
                                <?php if ($subItem['type'] === 'header'): ?>
                                    <h6 class="dropdown-header"><?php echo htmlspecialchars($subItem['title']); ?></h6>
                                <?php elseif ($subItem['type'] === 'divider'): ?>
                                    <div class="dropdown-divider"></div>
                                <?php elseif ($subItem['type'] === 'link'): ?>
                                    <a class="dropdown-item js-tab-trigger" 
                                       href="#" 
                                       data-route="<?php echo htmlspecialchars($subItem['route']); ?>" 
                                       data-title="<?php echo htmlspecialchars($subItem['title']); ?>">
                                        <?php echo htmlspecialchars($subItem['title']); ?>
                                    </a>
                                <?php elseif ($subItem['type'] === 'expandable'): ?>
                                    <a class="dropdown-item js-expandable" href="#">
                                        <?php echo htmlspecialchars($subItem['title']); ?>
                                    </a>
                                    <div class="nested-dropdown">
                                        <?php foreach ($subItem['items'] as $childItem): ?>
                                            <?php if ($childItem['type'] === 'link'): ?>
                                                <a class="dropdown-item js-tab-trigger" 
                                                   href="#"
                                                   data-route="<?php echo htmlspecialchars($childItem['route']); ?>"
                                                   data-title="<?php echo htmlspecialchars($childItem['title']); ?>">
                                                    <?php echo htmlspecialchars($childItem['title']); ?>
                                                </a>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Obtém a lista de módulos disponíveis para o usuário
     */
    public function getModulosDisponiveis() {
        try {
            if (empty($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
                error_log("❌ Erro: getModulosDisponiveis() chamado sem AJAX");
                http_response_code(403);
                echo json_encode(['sucesso' => false, 'erro' => 'Acesso não permitido']);
                return;
            }
            
            $modulos_usuario = $_COOKIE['modulos_usuario'] ?? '';
            $modulo_atual    = $_COOKIE['modulo_usuario'] ?? '';
            $modulos_array   = explode(',', $modulos_usuario);
            
            echo json_encode([
                'sucesso'             => true,
                'modulo_atual'        => $modulo_atual,
                'modulos_disponiveis' => $modulos_array
            ]);
        } catch (Throwable $e) {
            error_log("❌ Erro inesperado em ModuloController->getModulosDisponiveis(): " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['sucesso' => false, 'erro' => 'Erro interno do sistema']);
        }
    }
}
?>