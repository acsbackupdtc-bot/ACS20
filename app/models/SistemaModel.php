<?php
require_once __DIR__ . '/../config/Database.php';

class SistemaModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Retorna a estrutura fixa de campos da listagem
     */
    public function getCamposListagem(): array {
        return [
            ['Campo' => '_ESC_Sistema',  'Label' => 'Nome do Sistema'],
            ['Campo' => '_ESC_nSerie',   'Label' => 'Nº de Série'],
            ['Campo' => '_ESC_empresa',  'Label' => 'Empresa'],
            ['Campo' => '_ESC_cgc',      'Label' => 'CGC/CPF'],
            ['Campo' => '_ESC_Endereco', 'Label' => 'Endereço'],
            ['Campo' => '_ESC_cidade',   'Label' => 'Cidade'],
            ['Campo' => '_ESC_Bairro',   'Label' => 'Bairro'],
            ['Campo' => '_ESC_Cep',      'Label' => 'CEP'],
            ['Campo' => '_ESC_Telefone', 'Label' => 'Telefone'],
            ['Campo' => '_ESC_UF',       'Label' => 'UF'],
        ];
    }

    /**
     * Busca dados reais da tabela ES_SETUP (SELECT PIVOTADO)
     */
    public function getSistemasAtivos(): array {
        $sql = "SELECT 
                MAX(CASE WHEN Chave = '_ESC_Sistema' THEN Valor END) AS _ESC_Sistema,
                MAX(CASE WHEN Chave = '_ESC_nSerie' THEN Valor END) AS _ESC_nSerie,
                MAX(CASE WHEN Chave = '_ESC_empresa' THEN Valor END) AS _ESC_empresa,
                CASE 
                    WHEN LEN(MAX(CASE WHEN Chave = '_ESC_cgc' THEN Valor END)) = 11 
                    THEN SUBSTRING(MAX(CASE WHEN Chave = '_ESC_cgc' THEN Valor END), 1, 3) + '.' + 
                         SUBSTRING(MAX(CASE WHEN Chave = '_ESC_cgc' THEN Valor END), 4, 3) + '.' + 
                         SUBSTRING(MAX(CASE WHEN Chave = '_ESC_cgc' THEN Valor END), 7, 3) + '-' + 
                         SUBSTRING(MAX(CASE WHEN Chave = '_ESC_cgc' THEN Valor END), 10, 2)
                    WHEN LEN(MAX(CASE WHEN Chave = '_ESC_cgc' THEN Valor END)) = 14 
                    THEN SUBSTRING(MAX(CASE WHEN Chave = '_ESC_cgc' THEN Valor END), 1, 2) + '.' + 
                         SUBSTRING(MAX(CASE WHEN Chave = '_ESC_cgc' THEN Valor END), 3, 3) + '.' + 
                         SUBSTRING(MAX(CASE WHEN Chave = '_ESC_cgc' THEN Valor END), 6, 3) + '/' + 
                         SUBSTRING(MAX(CASE WHEN Chave = '_ESC_cgc' THEN Valor END), 9, 4) + '-' + 
                         SUBSTRING(MAX(CASE WHEN Chave = '_ESC_cgc' THEN Valor END), 13, 2)
                    ELSE MAX(CASE WHEN Chave = '_ESC_cgc' THEN Valor END)
                END AS _ESC_cgc,
                MAX(CASE WHEN Chave = '_ESC_Endereco' THEN Valor END) AS _ESC_Endereco,
                MAX(CASE WHEN Chave = '_ESC_cidade' THEN Valor END) AS _ESC_cidade,
                MAX(CASE WHEN Chave = '_ESC_Bairro' THEN Valor END) AS _ESC_Bairro,
                CASE 
                    WHEN LEN(MAX(CASE WHEN Chave = '_ESC_Cep' THEN Valor END)) = 8 
                    THEN SUBSTRING(MAX(CASE WHEN Chave = '_ESC_Cep' THEN Valor END), 1, 5) + '-' + 
                         SUBSTRING(MAX(CASE WHEN Chave = '_ESC_Cep' THEN Valor END), 6, 3)
                    ELSE MAX(CASE WHEN Chave = '_ESC_Cep' THEN Valor END)
                END AS _ESC_Cep,
                CASE 
                    WHEN LEN(MAX(CASE WHEN Chave = '_ESC_Telefone' THEN Valor END)) = 11 
                    THEN '(' + SUBSTRING(MAX(CASE WHEN Chave = '_ESC_Telefone' THEN Valor END), 1, 2) + ') ' + 
                         SUBSTRING(MAX(CASE WHEN Chave = '_ESC_Telefone' THEN Valor END), 3, 5) + '-' + 
                         SUBSTRING(MAX(CASE WHEN Chave = '_ESC_Telefone' THEN Valor END), 8, 4)
                    WHEN LEN(MAX(CASE WHEN Chave = '_ESC_Telefone' THEN Valor END)) = 10 
                    THEN '(' + SUBSTRING(MAX(CASE WHEN Chave = '_ESC_Telefone' THEN Valor END), 1, 2) + ') ' + 
                         SUBSTRING(MAX(CASE WHEN Chave = '_ESC_Telefone' THEN Valor END), 3, 4) + '-' + 
                         SUBSTRING(MAX(CASE WHEN Chave = '_ESC_Telefone' THEN Valor END), 7, 4)
                    ELSE MAX(CASE WHEN Chave = '_ESC_Telefone' THEN Valor END)
                END AS _ESC_Telefone,
                MAX(CASE WHEN Chave = '_ESC_UF' THEN Valor END) AS _ESC_UF
                FROM Es_Setup
                WHERE Chave IN (
                    '_ESC_Sistema','_ESC_nSerie','_ESC_empresa','_ESC_cgc',
                    '_ESC_Endereco','_ESC_cidade','_ESC_Bairro',
                    '_ESC_Cep','_ESC_Telefone','_ESC_UF'
                );";

        try {
            $results = $this->db->query($sql);

            if (empty($results)) {
                error_log("❌ ES_SETUP pivotado retornou vazio em getSistemasAtivos()");
                return $this->getDadosMock();
            }

            return $results;
        } catch (Exception $e) {
            error_log("❌ Erro em SistemaModel->getSistemasAtivos(): " . $e->getMessage());
            return $this->getDadosMock();
        }
    }

    /**
     * Dados mock para fallback
     */
    private function getDadosMock(): array {
        return [
            [
                '_ESC_Sistema'  => 'ERP Avançado 3.0', 
                '_ESC_nSerie'   => 'INST-2025-ABCD-9999',
                '_ESC_empresa'  => 'Tecnologia Alpha Ltda.',
                '_ESC_cgc'      => '00.000.000/0001-00',
                '_ESC_Endereco' => 'Rua da Tecnologia, 123',
                '_ESC_cidade'   => 'São Paulo',
                '_ESC_Bairro'   => 'Industrial',
                '_ESC_Cep'      => '01000-000',
                '_ESC_Telefone' => '(11) 98765-4321',
                '_ESC_UF'       => 'SP'
            ]
        ];
    }
}
?>