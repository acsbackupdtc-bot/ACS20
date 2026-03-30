<?php
/**
 * ARQUIVO: home_dashboard.php
 * VISÃO: Dashboard da Home
 */
?>

<div class="home-dashboard-overlay">
        
    <!-- CABEÇALHO PRINCIPAL -->
    <div class="home-header">
        <div class="logo-container">
            <i class="fa fa-rocket logo-icon"></i>
            <h1 class="system-title">ACSWeb</h1>
        </div>
        <p class="system-subtitle">Sistema Gerencial Integrado</p>
    </div>

    <!-- SAUDAÇÃO DO USUÁRIO -->
    <?php if (isset($nome_usuario)): ?>
        <div class="user-welcome-card">
            <div class="user-avatar">
                <i class="fa fa-user-circle"></i>
            </div>
            <div class="user-info">
                <h3>
                    Olá, <span class="user-name"><?php echo htmlspecialchars($nome_usuario); ?></span>!
                </h3>
                <p class="welcome-message">Seu ambiente está pronto para uso</p>
            </div>
        </div>
    <?php endif; ?>

    <!-- ESTATÍSTICAS RÁPIDAS -->
    <div class="quick-stats">
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fa fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <span class="stat-number">Sistema</span>
                <span class="stat-label">Online</span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fa fa-cube"></i>
            </div>
            <div class="stat-info">
                <span class="stat-number">Módulo</span>
                <span class="stat-label">
                    <?php echo htmlspecialchars($_COOKIE['modulo_usuario'] ?? 'Principal'); ?>
                </span>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fa fa-clock"></i>
            </div>
            <div class="stat-info">
                <span class="stat-number"><?php echo date('H:i'); ?></span>
                <span class="stat-label"><?php echo date('d/m/Y'); ?></span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fa fa-users"></i>
            </div>
            <div class="stat-info" 
                 onclick="executarAcao()" 
                 data-target="#modalQuantidadeUsuario"  
                 data-toggle="modal"  
                 data-auto-refresh="true">
                <span class="stat-number">Usuários Logados</span>
                <span class="stat-label"><?php echo date('d/m/Y'); ?></span>
            </div>
        </div>
    </div>

    <!-- CALL TO ACTION COMPACTO -->
    <div class="cta-section">
        <div class="cta-content">
            <i class="fa fa-compass cta-icon"></i>
            <h3>Comece a Navegar</h3>
            <p class="cta-description">
                Use o menu superior para acessar as funcionalidades
            </p>
            <div class="cta-features">
                <span class="feature-tag">📋 Tabelas</span>
                <span class="feature-tag">📈 Movimentação</span>
                <span class="feature-tag">📊 Relatórios</span>
                <span class="feature-tag">🔄 Processos</span>
            </div>
        </div>
    </div>

    <!-- RODAPÉ -->
    <div class="home-footer">
        <p class="footer-text">
            <i class="fa fa-shield"></i>
            Sistema seguro e otimizado para sua produtividade
        </p>
    </div>

</div>