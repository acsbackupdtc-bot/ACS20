<?php


/*funcao para verificar o login ele usara os cookies */
function atualizaInfoLogin($conn) {
    // === PARTE 1: PEGAR IP DO CLIENTE ===
    $ip_cliente = "IP não identificado";
    if(isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip_cliente = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else if(isset($_SERVER['HTTP_CLIENT_IP'])) {
        $ip_cliente = $_SERVER['HTTP_CLIENT_IP'];
    } else if(isset($_SERVER['REMOTE_ADDR'])) {
        $ip_cliente = $_SERVER['REMOTE_ADDR'];
    }
    
    // === PARTE 2: GERAR ID DA SESSÃO ===
    $userId = $_COOKIE['user_auth_id'] ?? '0';
    $sessionId = $userId . '_' . $ip_cliente . '_' . uniqid() . '_' . time();
    
    // === PARTE 3: MONTAR LOGADOINFO ===
    $logadoInfo = $ip_cliente . '|' .
                 ($_COOKIE['user_name'] ?? 'N/A') . '|' .
                 ($_COOKIE['modulo_usuario'] ?? 'N/A') . '|' .
                 ($_COOKIE['empresa_id'] ?? 'N/A') . '|' .
                 basename($_SERVER['PHP_SELF']) . '|' .
                 date('Y-m-d H:i:s') . '|';
    
    try {
        // === PARTE 4: DELETE DA SESSÃO ANTERIOR ===
        $idSessaoParaDelete = (int)$sessionId;
        $sqlDelete = "DELETE FROM Es_UsuarioLogin 
                     WHERE UL_IDSessao = ? 
                     AND UL_Estacao = ?";
        $stmt = $conn->prepare($sqlDelete);
        $stmt->execute([$idSessaoParaDelete, $ip_cliente]);
        
        // === PARTE 5: INSERT DA NOVA SESSÃO ===
        $novoId = newID_sqlsrv($conn, 'QRYES_USUARIOLOGIN');
        $dataHora = date('Y-m-d H:i:s');
        $usuarioId = $_COOKIE['user_auth_id'] ?? '0';
        
        $sqlInsert = "INSERT INTO Es_UsuarioLogin 
                     (ID, Ass, DataHora, UL_Estacao, UL_LoginInfo, UL_Bloqueado, UL_IDSessao) 
                     VALUES (?, ?, ?, ?, ?, 'N', ?)";
        
        $stmt = $conn->prepare($sqlInsert);
        $stmt->execute([
            $novoId,
            $usuarioId,
            $dataHora,
            $ip_cliente,
            $logadoInfo,
            $sessionId
        ]);
        
        // === PARTE 6: CHAMAR VERIFICAESTACAOLOGADA ===
        verificaEstacaoLogada();
        
        return true;
        
    } catch (Exception $e) {
        gravaLog('Erro em atualizaInfoLogin:' . PHP_EOL . $e->getMessage());
        return false;
    }
}


/*-------------------------------- */
function newID_sqlsrv($conn, string $nomeTab, string $bd = ''): int
{
    // 1. Tratamento de Erro Básico e Formatação do Nome
    $nomeTab = trim($nomeTab);
    if (empty($nomeTab)) {
        throw new Exception("Nome da tabela está vazio");
    }

    // Nota: O parâmetro $bd não está como opcional na sua assinatura, mas a lógica o trata como tal.
    $dbPrefix = !empty($bd) ? $bd . ".dbo." : "";
    $chave = strtoupper($nomeTab);
    $repete = false;

    // A variável que será usada para buscar o valor do banco
    $valorDoBanco = 0; 
    
    do {
        $repete = false;
        $novoID = 1;
        $achou = false;

        try {
            // Inicia a transação
            if (sqlsrv_begin_transaction($conn) === false) {
                throw new Exception("Falha ao iniciar a transação.");
            }

            // 3. SELEÇÃO COM BLOQUEIO EXCLUSIVO (XLOCK)
            // SQL Server usa marcadores de posição '?' com sqlsrv_prepare.
            $sqlSelect = "SELECT Valor FROM {$dbPrefix}ES_SETUP WITH (XLOCK, ROWLOCK) WHERE CHAVE = ?";
            
            // O valor de $chave é passado como um array de parâmetros para sqlsrv_prepare
            $params = array(
                array($chave, SQLSRV_PARAM_IN, SQLSRV_PHPTYPE_STRING, SQLSRV_SQLTYPE_VARCHAR)
            );

            // Prepara o statement
            $stmtSelect = sqlsrv_prepare($conn, $sqlSelect, $params);
            if ($stmtSelect === false) {
                // Erro de preparo
                throw new Exception("Erro de Preparação do SELECT: " . print_r(sqlsrv_errors(), true));
            }

            // Executa o statement
            if (sqlsrv_execute($stmtSelect) === false) {
                // Erro de execução (pode ser Deadlock/Timeout)
                throw new Exception("Erro de Execução do SELECT: " . print_r(sqlsrv_errors(), true));
            }
            
            // Tenta buscar o registro
            if (sqlsrv_fetch($stmtSelect)) {
                $achou = true;
                // Pega o valor da primeira (e única) coluna (índice 0)
                $valorLido = sqlsrv_get_field($stmtSelect, 0); 
                $novoID = (int) $valorLido;
            }

            // 4. Determina o ID e prepara o comando de atualização/inserção
            if ($novoID === 1 && !$achou) {
                // Se é o primeiro ID, insere o registro com o próximo valor ('2')
                $proximoValor = '2'; // Valor a ser salvo
                $sqlUpdate = "INSERT INTO {$dbPrefix}ES_SETUP (Valor, Chave) VALUES (?, ?)";
                $paramsUpdate = array(
                    array($proximoValor, SQLSRV_PARAM_IN, SQLSRV_PHPTYPE_STRING, SQLSRV_SQLTYPE_VARCHAR),
                    array($chave, SQLSRV_PARAM_IN, SQLSRV_PHPTYPE_STRING, SQLSRV_SQLTYPE_VARCHAR)
                );
            } else {
                // Se já existe, incrementa o valor para o próximo ID
                $proximoValor = (string)($novoID + 1); // Valor a ser salvo (incrementado)
                $sqlUpdate = "UPDATE {$dbPrefix}ES_SETUP SET VALOR = ? WHERE Chave = ?";
                $paramsUpdate = array(
                    array($proximoValor, SQLSRV_PARAM_IN, SQLSRV_PHPTYPE_STRING, SQLSRV_SQLTYPE_VARCHAR),
                    array($chave, SQLSRV_PARAM_IN, SQLSRV_PHPTYPE_STRING, SQLSRV_SQLTYPE_VARCHAR)
                );
            }

            // 6. Executa a Atualização e o Commit
            $stmtUpdate = sqlsrv_prepare($conn, $sqlUpdate, $paramsUpdate);
            if ($stmtUpdate === false || sqlsrv_execute($stmtUpdate) === false) {
                 // Erro no INSERT/UPDATE/EXECUTE
                 throw new Exception("Erro no UPDATE/INSERT: " . print_r(sqlsrv_errors(), true));
            }
            
            // Confirma a transação, liberando o bloqueio
            if (sqlsrv_commit($conn) === false) {
                throw new Exception("Falha ao commitar a transação.");
            }

            // Retorna o ID que acabou de ser reservado
            return $novoID;

        } catch (Exception $e) {
            // Em caso de erro (PDOException não existe, usamos Exception geral)
            
            // Tenta fazer o Rollback (Sqlsrv_rollback retorna false em falha, mas aqui ele reverte)
            if (sqlsrv_rollback($conn) === false) {
                // Se o rollback falhar, o sistema está em estado inconsistente, mas lançamos o erro original
            }
            
            // Lógica de repetição: Simplesmente relançamos o erro.
            throw $e;
        }
    } while ($repete);
}


/*Essa funcao roda a string e retorna so o numero usada em telefones cpf, cnpj e etc e verifica 
se é decimal  caso seja retorna com ponto*/
function esSoNumero($s, $temDecimal = false) {
    $resultado = '';
    
    for ($i = 0; $i < strlen($s); $i++) {
        $char = $s[$i];
        
        if (is_numeric($char)) {
            $resultado .= $char;
        }

        else if ($temDecimal && $char === '.') {
            $resultado .= $char;
        }
    }
    
    return $resultado;
}


/*funcao para gerar o codigo de barra */
function EsDigitoCodigoBarra(string $codigobarra): string {
    $indice = '43290876543298765432987654329876543298765432';
    $soma = 0;
    
    for ($contador = 0; $contador < 44; $contador++) {
        if ($contador != 4) { 
            $soma += ((int)$codigobarra[$contador] * (int)$indice[$contador]);
        }
    }
    
    $digito = 11 - ($soma % 11);
    if ($digito <= 1 || $digito > 9) {
        $digito = 1;
    }
    
    $codigobarra[4] = (string)$digito;
    
    return $codigobarra;
}

/*valida o codigo de barras */
function EsValidaCodigoBarra(string $codigobarra): bool {
    $indice = '43290876543298765432987654329876543298765432';
    $soma = 0;
    
    for ($contador = 0; $contador < 44; $contador++) {
        if ($contador != 4) { // Pula a posição 5 (índice 4 em PHP)
            $soma += ((int)$codigobarra[$contador] * (int)$indice[$contador]);
        }
    }
    
    $digito = 11 - ($soma % 11);
    if ($digito <= 1 || $digito > 9) {
        $digito = 1;
    }
    
    // Verifica se o dígito na posição 5 é igual ao calculado
    return ((int)$codigobarra[4] === $digito);
}


function EsLinhaEmCodigo(linhadigitavel : String) : String;
var
   codigobarra : String;
begin
   codigobarra := copy(linhadigitavel, 1, 3) + //Código do Banco
   copy(linhadigitavel, 4, 1) + //Moeda
   copy(linhadigitavel, 33, 1) + //Digito Verificador
   copy(linhadigitavel, 34, 4) + //fator de vencimento
   copy(linhadigitavel, 38, 10) + //valor do documento
   copy(linhadigitavel, 5, 1) + //Carteira
   copy(linhadigitavel, 6, 4) + //Agencia
   copy(linhadigitavel, 11, 2) + //Modalidade Cobranca
   copy(linhadigitavel, 13, 7) + //Código do Cliente
   copy(linhadigitavel, 20, 1) + copy(linhadigitavel, 22, 7) + //Nosso Numero
   copy(linhadigitavel, 29, 3); //Parcela
   codigobarra := EsDigitoCodigoBarra(codigobarra);

   result := codigobarra;
end;


/* funcao que Converte linha digitável em código de barras Identifica o que cada parte  
do código de barras representa e reorganiza os campos na ordem correta*/
function EsLinhaEmCodigo(string $linhadigitavel): String{
 
    $codigobarra = '';

    $codigobarra .= substr($linhadigitavel, 0, 3) .    // Código do Banco (pos 1-3)
                   substr($linhadigitavel, 3, 1) .     // Moeda (pos 4)
                   substr($linhadigitavel, 32, 1) .    // Digito Verificador (pos 33)
                   substr($linhadigitavel, 33, 4) .    // Fator de vencimento (pos 34-37)
                   substr($linhadigitavel, 37, 10) .   // Valor do documento (pos 38-47)
                   substr($linhadigitavel, 4, 1) .     // Carteira (pos 5)
                   substr($linhadigitavel, 5, 4) .     // Agencia (pos 6-9)
                   substr($linhadigitavel, 10, 2) .    // Modalidade Cobranca (pos 11-12)
                   substr($linhadigitavel, 12, 7) .    // Código do Cliente (pos 13-19)
                   substr($linhadigitavel, 19, 1) .    // Parte 1 do Nosso Numero (pos 20)
                   substr($linhadigitavel, 21, 7) .    // Parte 2 do Nosso Numero (pos 22-28)
                   substr($linhadigitavel, 28, 3);     // Parcela (pos 29-31)
    
    // Calcula o dígito verificador do código de barras
    $codigobarra = EsDigitoCodigoBarra($codigobarra);
    
    return $codigobarra;
}


function CalculaDigEAN13(String $Cod):String{

    function Par (int $Cod):bool{
         Result === fmod(Cod, 2) = 0;

         for (i, $SomaPar, )
    }

}

function CalculaDigEAN13(Cod:String):String;
function Par(Cod:Integer):Boolean;
begin
  Result:= Cod Mod 2 = 0 ;
end;
var i,SomaPar,SomaImpar:Integer;
begin
  SomaPar:=0;
  SomaImpar:=0;
  for i:=1 to 12 do
     if Par(i) then
        SomaPar:=SomaPar+StrToInt(Cod[i])
     else
        SomaImpar:=SomaImpar+StrToInt(Cod[i]);
        SomaPar:=SomaPar*3;
     i:=0;
     while i < (SomaPar+SomaImpar) do
        Inc(i,10);
  Result:=IntToStr(i-(SomaPar+SomaImpar));
end;

function CalculaDigEAN13(string $Cod): string {
    $Par = function(int $Cod): bool {
        return $Cod % 2 == 0;
    };
    
    $SomaPar = 0;
    $SomaImpar = 0;
    
    for ($i = 1; $i <= 12; $i++) {
        if ($Par($i)) {
            $SomaPar += intval($Cod[$i - 1]); // PHP arrays são 0-based
        } else {
            $SomaImpar += intval($Cod[$i - 1]);
        }
    }
    
    $SomaPar = $SomaPar * 3;
    
    $i = 0;
    while ($i < ($SomaPar + $SomaImpar)) {
        $i += 10;
    }
    
    return strval($i - ($SomaPar + $SomaImpar));
}

function AT(SubStr, Str:string;Igual:boolean=False):boolean;
begin
   if igual then
      Result := (UpperCase(SubStr) = UpperCase(str))
   else
      Result := Pos(UpperCase(SubStr),UpperCase(Str)) > 0;
end;

function EsGetParentForm(Control: TControl): TCustomForm;
begin
   while Control.Parent <> nil do Control := Control.Parent;
   if Control is TCustomForm then
      Result := TCustomForm(Control)
   else Result := nil;
end;


?>