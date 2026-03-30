<?php
// app/models/FormulaModel.php

require_once __DIR__ . '/../config/Database.php';

class FormulaModel {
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
                WHERE UPPER(Tabela) = UPPER('FORMULA') 
                  AND Visible = '1' 
                  AND Nome IS NOT NULL
                ORDER BY CampoBrowse";

        try {
            $results = $this->db->query($sql);
            return $results ?: $this->getCamposPadraoListagem();
        } catch (Exception $e) {
            error_log("❌ Erro em FormulaModel->getCamposListagem(): " . $e->getMessage());
            return $this->getCamposPadraoListagem();
        }
    }

    private function getCamposPadraoListagem(): array {
        return [
            ['Campo' => 'ID', 'Label' => 'Código'],
            ['Campo' => 'NOME', 'Label' => 'Nome da Fórmula'],
            ['Campo' => 'DESCRICAO', 'Label' => 'Descrição'],
            ['Campo' => 'ATIVO', 'Label' => 'Status']
        ];
    }

    /* -----------------------------
       Dados da LISTAGEM
    ----------------------------- */
    public function getFormulasAtivos(): array {
        $camposVisiveis = $this->getCamposListagem();
        if (empty($camposVisiveis)) {
            $camposVisiveis = $this->getCamposPadraoListagem();
        }

        $camposSelect = array_map(fn($c) => $c['Campo'], $camposVisiveis);
        $sql = "SELECT " . implode(', ', $camposSelect) . " FROM FORMULA ORDER BY ID";

        try {
            $results = $this->db->query($sql);
            return $results ?: [];
        } catch (Exception $e) {
            error_log("❌ Erro em FormulaModel->getFormulasAtivos(): " . $e->getMessage());
            return [];
        }
    }

    /* -----------------------------
       Campos do FORMULÁRIO
    ----------------------------- */
    public function getCamposFormulario(): array {
        $sql = "SELECT Nome as Campo, Label, EditMask, Required, VrPadrao, DataType, Ordem
                FROM ES_Dict 
                WHERE UPPER(Tabela) = UPPER('FORMULA') 
                  AND Nome IS NOT NULL
                  AND Visible = '1' 
                ORDER BY Ordem";

        try {
            $results = $this->db->query($sql);

            if ($results) {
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
                }, $results);
            } else {
                $campos = $this->getCamposFormularioPadrao();
            }

            usort($campos, fn($a, $b) => $a['ordem'] <=> $b['ordem']);
            return $campos;
        } catch (Exception $e) {
            error_log("❌ Erro em FormulaModel->getCamposFormulario(): " . $e->getMessage());
            return $this->getCamposFormularioPadrao();
        }
    }

    private function getCamposFormularioPadrao(): array {
        return [
            ['nome' => 'codigo', 'label' => 'Código da Fórmula', 'tipo' => 'text', 'obrigatorio' => true, 'tamanho_maximo' => 10, 'ordem' => 1],
            ['nome' => 'nome', 'label' => 'Nome da Fórmula', 'tipo' => 'text', 'obrigatorio' => true, 'tamanho_maximo' => 100, 'ordem' => 2],
            ['nome' => 'descricao', 'label' => 'Descrição', 'tipo' => 'textarea', 'obrigatorio' => false, 'tamanho_maximo' => 255, 'ordem' => 3],
            ['nome' => 'expressao', 'label' => 'Expressão', 'tipo' => 'text', 'obrigatorio' => true, 'tamanho_maximo' => 500, 'ordem' => 4],
            ['nome' => 'ativo', 'label' => 'Status', 'tipo' => 'select', 'obrigatorio' => true, 'opcoes' => ['S' => 'Ativo', 'N' => 'Inativo'], 'ordem' => 5]
        ];
    }

    /* -----------------------------
       Buscar por ID
    ----------------------------- */
    public function buscarPorId($id): array {
        $sql = "SELECT * FROM FORMULA WHERE ID = :id";
        try {
            $results = $this->db->query($sql, [':id' => $id]);
            return $results[0] ?? [];
        } catch (Exception $e) {
            error_log("❌ Erro em FormulaModel->buscarPorId(): " . $e->getMessage());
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

		$sql = "DELETE FROM FORMULA WHERE ID = :id";
		try {
			$linhas = $this->db->execute($sql, [':id' => $id]);
			return [
				'success' => $linhas > 0,
				'message' => $linhas > 0 ? '' : 'Nenhum registro excluído.'
			];
		} catch (Exception $e) {
			error_log("❌ Erro em FormulaModel->excluirPorId(): " . $e->getMessage());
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

        $sql = "INSERT INTO FORMULA (" . implode(', ', $colunas) . ")
                VALUES (" . implode(', ', $placeholders) . ")";

        try {
            $linhas = $this->db->execute($sql, $params);
            return [
                'success' => $linhas > 0,
                'message' => $linhas > 0 ? '' : 'Nenhum registro inserido.'
            ];
        } catch (Exception $e) {
            error_log("❌ Erro em FormulaModel->inserir(): " . $e->getMessage());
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

        $sql = "UPDATE FORMULA SET " . implode(', ', $set) . " WHERE ID = :id";

        try {
            $linhas = $this->db->execute($sql, $params);
            return [
                'success' => $linhas > 0,
                'message' => $linhas > 0 ? '' : 'Nenhum registro atualizado.'
            ];
        } catch (Exception $e) {
            error_log("❌ Erro em FormulaModel->atualizar(): " . $e->getMessage());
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
