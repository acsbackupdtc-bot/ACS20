<?php
// app/views/principal.php
require_once __DIR__ . '/../controllers/MeuPerfilController.php';
$registrosMeuPerfil = MeuPerfilController::carregarDadosPerfil();
$final_logout_url = $logout_url ?? 'http://acs.local/logout';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACSWeb - Sistema Gerencial</title>
    <link rel="icon" 
          href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚡</text></svg>">

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <!-- Seus CSS customizados -->
    <link href="/css/principal.css" rel="stylesheet">
    <link href="/css/menu.css" rel="stylesheet">
    <link href="/css/menu-expandable.css" rel="stylesheet">
    <link href="/css/tabs-responsive.css" rel="stylesheet">
    <link href="/css/home_dashboard.css" rel="stylesheet">
    <link href="/css/Usuariosinput.css" rel="stylesheet">
    <link href="/css/erp-listagem.css" rel="stylesheet">
    <link href="/css/erp-formulario.css" rel="stylesheet">
    <link href="/css/forms.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/erp-modais.css">
    <link rel="stylesheet" href="/css/erp-actions.css">
    <link rel="stylesheet" href="/css/erp-alertas.css">
</head>

<body>

<!-- MENU SUPERIOR BOOTSTRAP 5 -->
<nav class="navbar navbar-icon-top navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">ACSWeb</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- ITENS DO MENU DINÂMICO -->
            <ul class="navbar-nav me-auto">
                <?php foreach ($menu_items as $item): ?>
                <?php if ($item['type'] === 'link'): 
                    $is_active = ($item['is_home'] ?? false) ? 'active' : '';
                ?>
                    <li class="nav-item">
                        <a class="nav-link js-tab-trigger <?php echo $is_active; ?>" href="#" 
                           data-route="<?php echo htmlspecialchars($item['route']); ?>" 
                           data-title="<?php echo htmlspecialchars($item['title']); ?>">
                            <i class="fa <?php echo htmlspecialchars($item['icon']); ?>"></i> 
                            <?php echo htmlspecialchars($item['title']); ?>
                        </a>
                    </li>

                <?php elseif ($item['type'] === 'dropdown'): 
                    $dropdown_id = 'dropdown-' . str_replace(' ', '-', strtolower($item['title']));
                ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="<?php echo $dropdown_id; ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa <?php echo htmlspecialchars($item['icon']); ?>"></i> 
                            <?php echo htmlspecialchars($item['title']); ?>
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="<?php echo $dropdown_id; ?>">
                            <?php foreach ($item['items'] as $subItem): ?>
                                <?php if ($subItem['type'] === 'header'): ?>
                                    <li><h6 class="dropdown-header"><?php echo htmlspecialchars($subItem['title']); ?></h6></li>
                                <?php elseif ($subItem['type'] === 'divider'): ?>
                                    <li><hr class="dropdown-divider"></li>
                                <?php elseif ($subItem['type'] === 'link'): ?>
                                    <li>
                                        <a class="dropdown-item js-tab-trigger" href="#" 
                                           data-route="<?php echo htmlspecialchars($subItem['route']); ?>" 
                                           data-title="<?php echo htmlspecialchars($subItem['title']); ?>">
                                            <?php echo htmlspecialchars($subItem['title']); ?>
                                        </a>
                                    </li>
                                <?php elseif ($subItem['type'] === 'expandable'): ?>
                                    <li>
                                        <a class="dropdown-item js-expandable js-tab-trigger" href="#"
                                           data-route="<?php echo htmlspecialchars($subItem['route']); ?>"
                                           data-title="<?php echo htmlspecialchars($subItem['title']); ?>">
                                            <?php echo htmlspecialchars($subItem['title']); ?>
                                        </a>
                                        <ul class="nested-dropdown">
                                            <?php foreach ($subItem['items'] as $childItem): ?>
                                                <?php if ($childItem['type'] === 'link'): ?>
                                                    <li>
                                                        <a class="dropdown-item js-tab-trigger" href="#"
                                                           data-route="<?php echo htmlspecialchars($childItem['route']); ?>"
                                                           data-title="<?php echo htmlspecialchars($childItem['title']); ?>">
                                                            <?php echo htmlspecialchars($childItem['title']); ?>
                                                        </a>
                                                    </li>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </ul>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endif; ?>
                <?php endforeach; ?>
            </ul>

            <!-- MENU DO USUÁRIO -->
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-expanded="true">
                        <i class="fa fa-user"></i> 
                        <?php echo htmlspecialchars($usuario_logado ?? 'Usuário'); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownUser">
                        <li><h6 class="dropdown-header">Módulo Atual</h6></li>
                        <li><div class="dropdown-item-text">
                            <small id="modulo-atual-display" data-original="<?php echo htmlspecialchars($_COOKIE['modulo_usuario'] ?? ''); ?>">
                                <i class="fa fa-cube text-primary"></i> 
                                <?php echo htmlspecialchars($_COOKIE['modulo_usuario'] ?? 'Nenhum'); ?>
                            </small>
                        </div></li>
                        
                        <?php
                        $modulos_disponiveis = [];
                        if (isset($_COOKIE['modulos_usuario']) && !empty($_COOKIE['modulos_usuario'])) {
                            $modulos_disponiveis = explode(',', $_COOKIE['modulos_usuario']);
                        }
                        $modulo_atual = $_COOKIE['modulo_usuario'] ?? '';
                        ?>
                        
                        <?php if (count($modulos_disponiveis) > 1): ?>
                            <li><h6 class="dropdown-header">Trocar Módulo</h6></li>
                            <?php foreach ($modulos_disponiveis as $modulo): ?>
                                <?php if ($modulo !== $modulo_atual): ?>
                                    <li>
                                        <a class="dropdown-item js-trocar-modulo" href="#" data-modulo="<?php echo htmlspecialchars($modulo); ?>">
                                            <i class="fa fa-exchange fa-fw text-warning"></i> 
                                            <?php echo htmlspecialchars($modulo); ?>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        
                        <li><h6 class="dropdown-header">Opções de Conta</h6></li>
                        <li>
                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalMeuPerfil">
                                <i class="fa fa-id-card-o fa-fw"></i> Meu Perfil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item js-tab-trigger" href="#" data-route="frmSistema" data-title="Configurações">
                                <i class="fa fa-cog fa-fw"></i> Configurações
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#logoutConfirmModal">
                                <i class="fa fa-sign-out fa-fw"></i> Sair
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- CONTEÚDO PRINCIPAL -->
<div id="main-app" class="container-fluid">
    <div id="tabs-bar"></div>
    <div id="tabs-content-container">
        <?php echo $conteudo_principal ?? ''; ?>
    </div>
</div>

<!-- MODAIS BOOTSTRAP 5 -->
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
<div class="modal fade" id="modalMeuPerfil" tabindex="-1" aria-labelledby="modalMeuPerfilLabel">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalMeuPerfilLabel">Meu Perfil / Informações de Acesso</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div class="listagem-container">
                    <table class="table table-striped table-bordered tabela-dados">
                      <thead class="thead-dark">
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
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Usuários Conectados -->
<div class="modal fade" id="modalQuantidadeUsuario" tabindex="-1" role="dialog" aria-labelledby="modalQuantidadeUsuarioLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> 
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalQuantidadeUsuarioLabel">Usuários Conectados</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        <div class="modal-body">
          <div class="listagem-container">
            <table class="tabela-dados">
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
                <?php foreach ($registros as $registro): ?>
                  <tr>
                    <td><?= htmlspecialchars($registro['Computador']) ?></td>
                    <td><?= htmlspecialchars($registro['Usuário']) ?></td>
                    <td><?= htmlspecialchars($registro['Módulo']) ?></td>
                    <td><?= htmlspecialchars($registro['Filial']) ?></td>
                    <td><?= htmlspecialchars($registro['Diretório']) ?></td>
                    <td><?= htmlspecialchars($registro['Versão']) ?></td>
                    <td><?= htmlspecialchars($registro['Sessão']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
        </div>
      </div>
    </div>
</div>

<!-- Container global de alertas -->
<div id="erp-alert-container" class="erp-alert-container"></div>

<!-- Modal de Confirmação de Exclusão -->
<?php include __DIR__ . '/templates/ConfirmacaoModal.php'; ?>

<!-- SCRIPTS BOOTSTRAP 5 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Seus scripts customizados -->
<script src="/js/principal.js"></script>
<script src="/js/menu-expandable.js"></script>
<script src="/js/erp-alertas.js"></script>

</body>
</html>