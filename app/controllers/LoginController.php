<?php
// app/controllers/LoginController.php

require_once __DIR__ . '/../models/UsuarioModel.php'; 

class LoginController {

    private const AUTH_COOKIE_NAME = 'user_auth_id';
    private const AUTH_COOKIE_EXPIRY = 604800; // 7 dias

    /**
     * Exibe a página de login.
     */
    public function mostrarLogin($mensagem = null, $apelido_preenchido = '') {
        $msg_erro = $mensagem;
        $apelido_form = $apelido_preenchido;
        require_once __DIR__ . '/../views/login.php'; 
    }

    /**
     * Processa a submissão do formulário de login via POST.
     */
    public function processarLogin() {
        $apelido = trim($_POST['apelido'] ?? '');
        $senha   = $_POST['senha'] ?? ''; 
        
        if (empty($apelido) || empty($senha)) {
            error_log("❌ Erro: campos de login não preenchidos");
            $this->mostrarLogin('Preencha todos os campos.', $apelido);
            return;
        }

        $usuarioModel = new UsuarioModel();
        $resultado = $usuarioModel->autenticar($apelido, $senha);

        if ($resultado['sucesso']) {
            $usuario   = $resultado['usuario'];
            $expiracao = time() + self::AUTH_COOKIE_EXPIRY;
            
            // Cookies de autenticação e sessão
            setcookie(self::AUTH_COOKIE_NAME, $usuario['id'], $expiracao, '/', '', false, true);
            setcookie('user_name', $usuario['nome'], $expiracao, '/', '', false, false);
            setcookie('modulo_usuario', $usuario['modulo'], $expiracao, '/', '', false, false);
            setcookie('modulos_usuario', implode(',', $usuario['modulos']), $expiracao, '/', '', false, false);
            setcookie('nivel_usuario', (string)$usuario['nivel'], $expiracao, '/', '', false, false);

            header('Location: http://acs.local/dashboard'); 
            exit;
        } else {
            error_log("❌ Erro: falha na autenticação de usuário '{$apelido}' - " . $resultado['erro']);
            $this->mostrarLogin($resultado['erro'], $apelido);
        }
    }
    
    /**
     * Verifica se o usuário está logado via cookie.
     */
    public static function checkAuthCookie() {
        if (isset($_COOKIE[self::AUTH_COOKIE_NAME]) && !empty($_COOKIE[self::AUTH_COOKIE_NAME])) {
            return (int)$_COOKIE[self::AUTH_COOKIE_NAME];
        }
        return null;
    }
    
    /**
     * Remove o cookie de autenticação para fazer logout.
     */
    public static function logout() {
        if (isset($_COOKIE[self::AUTH_COOKIE_NAME])) {
            setcookie(self::AUTH_COOKIE_NAME, '', time() - 3600, '/');
            setcookie('modulo_usuario', '', time() - 3600, '/');
            setcookie('modulos_usuario', '', time() - 3600, '/');
            setcookie('nivel_usuario', '', time() - 3600, '/');
            setcookie('user_name', '', time() - 3600, '/');
        } else {
            error_log("❌ Erro: tentativa de logout sem cookie de autenticação");
        }
        header('Location: http://acs.local/'); 
        exit;
    }
}
?>