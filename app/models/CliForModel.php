<?php
// app/models/CliForModel.php
// Modelo para Cliente/Fornecedor seguindo o mesmo padrão do BancoModel

require_once __DIR__ . '/../config/Database.php';

class CliForModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /* -----------------------------
       Campos da LISTAGEM (grid)
    ----------------------------- */
    public function getCamposListagem(): array {
        $sql = "SELECT Nome as Campo, Label 
                FROM ES_Dict 
                WHERE UPPER(Tabela) = UPPER('CLIFOR') 
                  AND Visible = '1' 
				  AND CampoBrowse >= 1
                  AND Nome IS NOT NULL
                ORDER BY CampoBrowse";

        try {
            $results = $this->db->query($sql);
            return $results ?: $this->getCamposPadraoListagem();
        } catch (Exception $e) {
            error_log("❌ Erro em CliForModel->getCamposListagem(): " . $e->getMessage());
            return $this->getCamposPadraoListagem();
        }
    }

    private function getCamposPadraoListagem(): array {
        return [
            ['Campo' => 'ID', 'Label' => 'Código'],
            ['Campo' => 'NOME', 'Label' => 'Nome'],
            ['Campo' => 'TIPO', 'Label' => 'Tipo'],
            ['Campo' => 'CPF_CNPJ', 'Label' => 'CPF/CNPJ'],
            ['Campo' => 'TELEFONE', 'Label' => 'Telefone'],
            ['Campo' => 'ATIVO', 'Label' => 'Status']
        ];
    }

    /* -----------------------------
       Dados da LISTAGEM (limitado a 1000)
    ----------------------------- */
    public function getCliForAtivos(): array {
        $camposVisiveis = $this->getCamposListagem();
        if (empty($camposVisiveis)) {
            $camposVisiveis = $this->getCamposPadraoListagem();
        }

        // monta lista de colunas (ex.: ID, NOME, ...)
        $camposSelect = array_map(fn($c) => $c['Campo'], $camposVisiveis);

        // Proteção: se por algum motivo $camposSelect estiver vazio, usa colunas padrão
        if (empty($camposSelect)) {
            $camposSelect = array_map(fn($c) => $c['Campo'], $this->getCamposPadraoListagem());
        }

        // SQL Server: usa TOP 1000 para limitar
        $sql = "SELECT TOP 1000 " . implode(', ', $camposSelect) . " FROM CLIFOR ORDER BY ID";

        try {
            // Executa a query e retorna como array associativo
            $results = $this->db->query($sql);
            // Garante que o retorno seja array associativo (evita objetos pesados)
            if (is_array($results)) {
                return $results;
            }
            return [];
        } catch (Exception $e) {
            error_log("❌ Erro em CliForModel->getCliForAtivos(): " . $e->getMessage());
            return [];
        }
    }

    /* -----------------------------
       Campos do FORMULÁRIO
    ----------------------------- */
    public function getCamposFormulario(): array {
        $sql = "SELECT Nome as Campo, Label, EditMask, Required, VrPadrao, DataType, Ordem
                FROM ES_Dict 
                WHERE UPPER(Tabela) = UPPER('CLIFOR') 
                  AND Nome IS NOT NULL
                  AND Visible = '1' 
                ORDER BY Ordem";

        try {
            $results = $this->db->query($sql);

            $campos = array_map(function($row) {
                $nomeCampo = strtolower($row['Campo']);
                return [
                    'nome'          => $nomeCampo,
                    'label'         => $row['Label'],
                    'tipo'          => $this->mapDataTypeToInput($row['DataType']),
                    'obrigatorio'   => ($row['Required'] == '1'),
                    'tamanho_maximo'=> $row['EditMask'] ?? null,
                    'valor_padrao'  => $row['VrPadrao'] ?? '',
                    'ordem'         => $row['Ordem'] ?? 0
                ];
            }, $results ?: $this->getCamposFormularioPadrao());

            usort($campos, fn($a, $b) => $a['ordem'] <=> $b['ordem']);
            return $campos;
        } catch (Exception $e) {
            error_log("❌ Erro em CliForModel->getCamposFormulario(): " . $e->getMessage());
            return $this->getCamposFormularioPadrao();
        }
    }

    private function getCamposFormularioPadrao(): array {
        return [
            ['nome' => 'nome', 'label' => 'Nome', 'tipo' => 'text', 'obrigatorio' => true, 'tamanho_maximo' => 150],
            ['nome' => 'tipo', 'label' => 'Tipo', 'tipo' => 'select', 'obrigatorio' => true, 'opcoes' => ['cliente' => 'Cliente', 'fornecedor' => 'Fornecedor']],
            ['nome' => 'cpf_cnpj', 'label' => 'CPF / CNPJ', 'tipo' => 'text', 'obrigatorio' => false, 'tamanho_maximo' => 20],
            ['nome' => 'telefone', 'label' => 'Telefone', 'tipo' => 'text', 'obrigatorio' => false, 'tamanho_maximo' => 20],
            ['nome' => 'email', 'label' => 'E-mail', 'tipo' => 'text', 'obrigatorio' => false, 'tamanho_maximo' => 100],
            ['nome' => 'ativo', 'label' => 'Status', 'tipo' => 'select', 'obrigatorio' => true, 'opcoes' => ['S' => 'Ativo', 'N' => 'Inativo']]
        ];
    }

    /* -----------------------------
       Buscar por ID
    ----------------------------- */
    public function buscarPorId($id): array {
        $sql = "SELECT * FROM CLIFOR WHERE ID = :id";
        try {
            $results = $this->db->query($sql, [':id' => $id]);
            return $results[0] ?? [];
        } catch (Exception $e) {
            error_log("❌ Erro em CliForModel->buscarPorId(): " . $e->getMessage());
            return [];
        }
    }

    /* -----------------------------
       Excluir por ID
    ----------------------------- */
    public function excluirPorId($id): array {
        if (!is_numeric($id)) {
            return [
                'success' => false,
                'message' => 'ID inválido para exclusão.'
            ];
        }

        $sql = "DELETE FROM CLIFOR WHERE ID = :id";
        try {
            $linhas = $this->db->execute($sql, [':id' => $id]);
            return [
                'success' => $linhas > 0,
                'message' => $linhas > 0 ? '' : 'Nenhum registro excluído.'
            ];
        } catch (Exception $e) {
            error_log("❌ Erro em CliForModel->excluirPorId(): " . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /* -----------------------------
       Inserir dinâmico
    ----------------------------- */
    public function inserir(array $dados): array {
        $campos = $this->getCamposFormulario();
        $colunas = [];
        $placeholders = [];
        $params = [];

        foreach ($campos as $campo) {
            $nome = strtoupper($campo['nome']);
            if (isset($dados[$campo['nome']])) {
                $colunas[] = $nome;
                $placeholders[] = ':' . $campo['nome'];
                $params[':' . $campo['nome']] = $dados[$campo['nome']];
            }
        }

        if (empty($colunas)) {
            return ['success' => false, 'message' => 'Nenhum campo válido informado.'];
        }

        $sql = "INSERT INTO CLIFOR (" . implode(', ', $colunas) . ")
                VALUES (" . implode(', ', $placeholders) . ")";

        try {
            $linhas = $this->db->execute($sql, $params);
            return [
                'success' => $linhas > 0,
                'message' => $linhas > 0 ? '' : 'Nenhum registro inserido.'
            ];
        } catch (Exception $e) {
            error_log("❌ Erro em CliForModel->inserir(): " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /* -----------------------------
       Atualizar dinâmico
    ----------------------------- */
    public function atualizar(int $id, array $dados): array {
        $campos = $this->getCamposFormulario();
        $set = [];
        $params = [':id' => $id];

        foreach ($campos as $campo) {
            $nome = strtoupper($campo['nome']);
            if ($nome === 'ID') continue; // não atualiza ID
            if (isset($dados[$campo['nome']])) {
                $set[] = $nome . " = :" . $campo['nome'];
                $params[':' . $campo['nome']] = $dados[$campo['nome']];
            }
        }

        if (empty($set)) {
            return ['success' => false, 'message' => 'Nenhum campo válido para atualização.'];
        }

        $sql = "UPDATE CLIFOR SET " . implode(', ', $set) . " WHERE ID = :id";

        try {
            $linhas = $this->db->execute($sql, $params);
            return [
                'success' => $linhas > 0,
                'message' => $linhas > 0 ? '' : 'Nenhum registro atualizado.'
            ];
        } catch (Exception $e) {
            error_log("❌ Erro em CliForModel->atualizar(): " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /* -----------------------------
       Mapear DataType → input HTML
    ----------------------------- */
    private function mapDataTypeToInput($dataType): string {
        switch (strtoupper($dataType)) {
            case 'INT':
            case 'NUMERIC':
                return 'number';
            case 'DATE':
            case 'DATETIME':
                return 'date';
            case 'TEXTAREA':
                return 'textarea';
            case 'SELECT':
                return 'select';
            default:
                return 'text';
        }
    }
}
?>