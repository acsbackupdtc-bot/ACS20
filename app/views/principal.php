<?php
// app/views/principal.php
// Esta view renderiza o layout principal da aplicação (Menu e Área de Abas)
// Requer que as variáveis $menu_items, $usuario_logado e $logout_url sejam passadas pelo Controller.

// CORREÇÃO ESSENCIAL: Garante que $logout_url tenha um valor para o link não ficar vazio (href="")
// Se $logout_url não for passada pelo Controller, usa um fallback (o valor que estava no seu código original).
require_once __DIR__ . '/../controllers/MeuPerfilController.php';
$registrosMeuPerfil = MeuPerfilController::carregarDadosPerfil();
$final_logout_url = $logout_url ?? 'http://acs.local/logout';

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <!-- Metadados básicos -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACSWeb - Sistema Gerencial</title>
    <link rel="icon" 
          href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚡</text></svg>">

    <!-- BOOTSTRAP 5 para todo o sistema -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS ISOLADO DO BOOTSTRAP 4 APENAS PARA O MENU -->
    <style>
    /* Container isolador do Bootstrap 4 */
    .bootstrap4-menu {
        all: initial;
        display: block;
        position: relative;
        z-index: 1030;
    }
    
    .bootstrap4-menu * {
        all: unset;
        box-sizing: border-box;
    }
    
    /* Força o Bootstrap 4 apenas dentro deste container */
    .bootstrap4-menu {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        font-size: 1rem;
        line-height: 1.5;
        color: #212529;
    }
    
    /* Garante que o menu ocupe toda a largura */
    .bootstrap4-menu .navbar {
        width: 100% !important;
        position: relative !important;
    }
    
    /* Remove qualquer influência do BS5 no menu */
    .bootstrap4-menu {
        isolation: isolate;
    }
    </style>

    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <!-- CSS DO MENU (Bootstrap 4 + Custom) -->
    <link href="/css/menu-completo.css" rel="stylesheet">

    <!-- Estilos customizados do sistema (Bootstrap 5) -->
    <link href="/css/principal.css" rel="stylesheet">
    <link href="/css/tabs-responsive.css" rel="stylesheet">
    <link href="/css/home_dashboard.css" rel="stylesheet">
    <link href="/css/Usuariosinput.css" rel="stylesheet">
    <link href="/css/erp-listagem.css" rel="stylesheet">
    <link href="/css/erp-formulario.css" rel="stylesheet">
    <link href="/css/forms.css" rel="stylesheet">
    <link href="/css/erp-modais.css" rel="stylesheet">
    <link href="/css/erp-actions.css" rel="stylesheet">
    <link href="/css/erp-alertas.css" rel="stylesheet">
</head>

<body>

<!-- CONTAINER ISOLADO DO BOOTSTRAP 4 (APENAS MENU) -->
<div class="bootstrap4-menu">
    <!-- Bootstrap 4 CSS apenas para o menu -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- MENU SUPERIOR COM BOOTSTRAP 4 -->
    <nav class="navbar navbar-icon-top navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#">ACSWeb</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- ITENS DO MENU DINÂMICO -->
            <ul class="navbar-nav mr-auto">
                
                <?php foreach ($menu_items as $item): ?>
                <?php 
                if ($item['type'] === 'link'): 
                    $is_active = ($item['is_home'] ?? false) ? 'active' : '';
                ?>
                    <li class="nav-item <?php echo $is_active; ?>">
                        <a class="nav-link js-tab-trigger" href="#" 
                           data-route="<?php echo htmlspecialchars($item['route']); ?>" 
                           data-title="<?php echo htmlspecialchars($item['title']); ?>"> 
                            <i class="fa <?php echo htmlspecialchars($item['icon']); ?>"></i> 
                            <?php echo htmlspecialchars($item['title']); ?>
                            <?php if ($is_active): ?>
                                <span class="sr-only">(current)</span>
                            <?php endif; ?>
                        </a>
                    </li>

                <?php 
                elseif ($item['type'] === 'dropdown'): 
                    $dropdown_id = 'dropdown-' . str_replace(' ', '-', strtolower($item['title']));
                ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="<?php echo $dropdown_id; ?>" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa <?php echo htmlspecialchars($item['icon']); ?>"></i> 
                            <?php echo htmlspecialchars($item['title']); ?>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="<?php echo $dropdown_id; ?>">
                            <?php foreach ($item['items'] as $subItem): ?>
                                <?php if ($subItem['type'] === 'header'): ?>
                                    <h6 class="dropdown-header">
                                        <?php echo htmlspecialchars($subItem['title']); ?>
                                    </h6>
                                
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

            <!-- ÍCONES DA DIREITA (Menu de Perfil e Logout) -->
            <ul class="navbar-nav ml-auto">
                <!-- ITEM DO USUÁRIO LOGADO, AGORA COMO DROPDOWN -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownUser" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                        <i class="fa fa-user"></i> 
                        <?php echo htmlspecialchars($usuario_logado ?? 'Usuário'); ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownUser">
                        
                        <!-- SEÇÃO: MÓDULO ATUAL -->
                        <h6 class="dropdown-header">Módulo Atual</h6>
                        <div class="dropdown-item-text">
                            <small id="modulo-atual-display" data-original="<?php echo htmlspecialchars($_COOKIE['modulo_usuario'] ?? ''); ?>">
                                <i class="fa fa-cube text-primary"></i> 
                                <?php echo htmlspecialchars($_COOKIE['modulo_usuario'] ?? 'Nenhum'); ?>
                            </small>
                        </div>
                        
                        <!-- SEÇÃO: TROCAR MÓDULO (APARECE APENAS SE TIVER MAIS DE 1 MÓDULO) -->
                        <?php
                        // Obtém módulos disponíveis do cookie
                        $modulos_disponiveis = [];
                        if (isset($_COOKIE['modulos_usuario']) && !empty($_COOKIE['modulos_usuario'])) {
                            $modulos_disponiveis = explode(',', $_COOKIE['modulos_usuario']);
                        }
                        $modulo_atual = $_COOKIE['modulo_usuario'] ?? '';
                        ?>
                        
                        <?php if (count($modulos_disponiveis) > 1): ?>
                            <h6 class="dropdown-header">Trocar Módulo</h6>
                            <?php foreach ($modulos_disponiveis as $modulo): ?>
                                <?php if ($modulo !== $modulo_atual): ?>
                                    <a class="dropdown-item js-trocar-modulo" href="#" data-modulo="<?php echo htmlspecialchars($modulo); ?>">
                                        <i class="fa fa-exchange fa-fw text-warning"></i> 
                                        <?php echo htmlspecialchars($modulo); ?>
                                    </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <div class="dropdown-divider"></div>
                        <?php endif; ?>
                        
                        <!-- OPÇÕES DO PERFIL -->
                        <h6 class="dropdown-header">Opções de Conta</h6>

                        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalMeuPerfil">
                            <i class="fa fa-id-card-o fa-fw"></i> Meu Perfil
                        </a>

                        <a class="dropdown-item js-tab-trigger" href="#" data-route="frmSistema" data-title="Configurações">
                            <i class="fa fa-cog fa-fw"></i> Configurações
                        </a>
                        
                        <div class="dropdown-divider"></div>
                        
                        <!-- OPÇÃO DE SAIR (LOGOUT) -->
                        <a class="dropdown-item" href="#" 
                           data-bs-toggle="modal" 
                           data-bs-target="#logoutConfirmModal" 
                           data-logout-url="<?php echo htmlspecialchars($final_logout_url); ?>">
                            <i class="fa fa-sign-out fa-fw"></i> Sair
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</div>

<!-- CONTEÚDO PRINCIPAL DO SISTEMA (BOOTSTRAP 5) -->
<div id="main-app" class="container-fluid">
    
    <!-- BARRA ONDE FICAM OS TÍTULOS DAS ABAS -->
    <div id="tabs-bar">
        <!-- O JS INJETARÁ OS BOTÕES DAS ABAS AQUI -->
    </div>
    
    <!-- CONTAINER ONDE O CONTEÚDO HTML É INJETADO -->
    <div id="tabs-content-container">
        
        <!-- O PRIMEIRO CONTEÚDO (home_dashboard.php) É INJETADO AQUI -->
        <?php echo $conteudo_principal ?? ''; ?>
        
    </div>
</div>

<!-- Container global de alertas -->
<div id="erp-alert-container" class="erp-alert-container"></div>

<!-- MODAIS DO SISTEMA (BOOTSTRAP 5) -->

<!-- Modal de Confirmação de Logout -->
<div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutConfirmModalLabel">Confirmação de Saída</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                Você tem certeza que deseja sair do sistema ACSWeb?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="confirmLogoutButton" href="#" class="btn btn-danger">Sim, Sair</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Meu Perfil -->
<div class="modal fade" id="modalMeuPerfil" tabindex="-1" aria-labelledby="modalMeuPerfilLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalMeuPerfilLabel">Meu Perfil / Informações de Acesso</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div id="conteudoMeuPerfil">
                    <div class="listagem-container">
                        <table class="table table-striped table-bordered tabela-dados">
                            <thead class="table-dark">
                                <tr>
                                    <th>Módulo</th>
                                    <th>Usuário</th>
                                    <th>Apelido</th>
                                    <th>Nome</th>
                                    <th>Função</th>
                                    <th>Data/Horário</th>
                                    <th>Alteração Senha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($registrosMeuPerfil)): ?>
                                    <?php foreach ($registrosMeuPerfil as $registro): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($registro['modulo'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($registro['nome'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($registro['apelido'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($registro['nome'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($registro['funcao'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($registro['datahora'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($registro['datasenha'] ?? 'N/A') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-3">Nenhum registro encontrado</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Usuários Conectados -->
<div class="modal fade" id="modalQuantidadeUsuario" tabindex="-1" aria-labelledby="modalQuantidadeUsuarioLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalQuantidadeUsuarioLabel">Usuários Conectados</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div id="listaUsuariosBody">
                    <div class="listagem-container">
                        <table class="tabela-dados table table-striped">
                            <thead>
                                <tr>
                                    <th>Computador</th>
                                    <th>Usuário</th>
                                    <th>Módulo</th>
                                    <th>Filial</th>
                                    <th>Diretório</th>
                                    <th>Versão</th>
                                    <th>Início Sessão</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($registros) && is_array($registros)): ?>
                                    <?php foreach ($registros as $registro): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($registro['Computador'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($registro['Usuário'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($registro['Módulo'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($registro['Filial'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($registro['Diretório'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($registro['Versão'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($registro['Sessão'] ?? 'N/A') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-3">Nenhum usuário conectado</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmação Global (ERP) -->
<div class="modal fade" id="erp-confirm-modal" tabindex="-1" aria-labelledby="erpConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="erpConfirmModalLabel">Confirmação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <p id="erp-confirm-message">Tem certeza que deseja realizar esta ação?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="erp-confirm-ok">Confirmar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Carregamento Global -->
<div class="modal fade" id="erp-loading-modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
                <p class="mt-2 mb-0" id="erp-loading-message">Processando...</p>
            </div>
        </div>
    </div>
</div>

<!-- Inclui o modal de confirmação de exclusão se existir -->
<?php 
$confirmacaoModalPath = __DIR__ . '/templates/ConfirmacaoModal.php';
if (file_exists($confirmacaoModalPath)) {
    include $confirmacaoModalPath;
}
?>

<!-- SCRIPTS -->

<!-- jQuery (compatibilidade) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

<!-- BOOTSTRAP 4 APENAS PARA O MENU -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>

<!-- SISTEMA COMPLETO DO MENU (Bootstrap 4) -->
<script src="/js/menu-completo.js"></script>

<!-- BOOTSTRAP 5 PARA O SISTEMA -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SISTEMA PRINCIPAL (Bootstrap 5) -->
<script src="/js/principal.js"></script>

<!-- Alertas do sistema -->
<script src="/js/erp-alertas.js"></script>

</body>
</html>