<?php
// app/views/login.php
// As variáveis $msg_erro e $apelido_form são passadas pelo LoginController.php

// Define a URL base para recursos estáticos e o action do formulário
$base_url = 'http://acs.local'; 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes" />
    
    <!-- META TAGS OTIMIZADAS PARA MOBILE -->
    <meta name="description" content="Página de login do sistema BEMA TINTAS." />
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#516fa3">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    
    <title>ACS - BEMA TINTAS</title>
    
    <link rel="icon" type="image/png" href="/img/acs20.png"> 
    <link rel="apple-touch-icon" href="/img/acs20.png">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="/css/login.css">
</head>
<body>

    <div class="loginCard">
        
        <!-- SEÇÃO DA LOGO - LAYOUT ORIGINAL -->
        <section class="formSection" id="leftSection">
            <div class="logo-container">
                <img src="/img/logo.png" alt="Logo Bema Tintas" id="imgCliente" loading="eager">
            </div>
        </section>
        
        <!-- SEÇÃO DO FORMULÁRIO - LAYOUT ORIGINAL -->
        <section class="formSection" id="rightSection">
            <div class="form">
                <h2>Login</h2>
                
                <?php if (isset($msg_erro) && !empty($msg_erro)): ?>
                    <div class="erro-mensagem" role="alert" aria-live="polite">
                        <?php echo htmlspecialchars($msg_erro); ?>
                    </div>
                <?php endif; ?>

                <form action="<?php echo $base_url; ?>/processar_login" method="post" id="loginForm">
                    
                    <div class="input-group">
                        <input 
                            type="text" 
                            name="apelido" 
                            placeholder="Usuário" 
                            required 
                            class="inputLogin"
                            autocomplete="username" 
                            value="<?php echo htmlspecialchars($apelido_form ?? ''); ?>"
                            aria-label="Usuário"
                            enterkeyhint="next"
                        />
                    </div>
                    
                    <div class="input-group">
                        <input 
                            type="password" 
                            name="senha" 
                            placeholder="Senha" 
                            required 
                            class="inputLogin"
                            autocomplete="current-password"
                            id="senhaInput"
                            aria-label="Senha"
                            enterkeyhint="done"
                        />
                        <i class="material-icons password-toggle" 
                           onclick="togglePasswordVisibility()" 
                           role="button" 
                           aria-label="Mostrar senha"
                           aria-pressed="false"
                           tabindex="0">
                           visibility
                        </i>
                    </div>

                    <button type="submit" class="formBtn" id="loginButton">
                        Entrar
                    </button>
                </form>
            </div>
            
            <!-- LOGO DO DESENVOLVEDOR -->
            <img src="/img/logo-data.png" 
                 alt="Logo do Desenvolvedor - DATA" 
                 class="logoDesenvolvedor" 
                 id="imgEmpresa">  
        </section>  
        
    </div>
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <!-- SCRIPT DE FUNCIONALIDADE DE LOGIN -->
    <script src="/js/login.js" defer></script>
</body>
</html>