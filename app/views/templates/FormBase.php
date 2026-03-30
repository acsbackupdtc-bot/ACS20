<?php
// app/views/templates/FormBase.php

abstract class FormBase {
    protected $titulo;
    protected $entidade;
    protected $campos = [];
    
    public function __construct($titulo, $entidade) {
        $this->titulo = $titulo;
        $this->entidade = $entidade;
        $this->definirCampos();
    }
    
    // MÉTODOS ABSTRATOS - Você implementa nos forms específicos
    abstract protected function definirCampos();
    abstract protected function carregarDados($id);
    abstract protected function validarDados($dados);
    
    // MÉTODOS CONCRETOS - Já prontos
    public function renderizar() {
        return "
        <div class='form-container'>
            <h2>{$this->titulo}</h2>
            
            <div class='abas'>
                <button type='button' class='aba-btn active' data-aba='listagem'>📋 Listagem</button>
                <button type='button' class='aba-btn' data-aba='cadastro'>✏️ Cadastro</button>
            </div>
            
            <div class='aba-conteudo'>
                <div class='aba-pane active' id='listagem'>
                    {$this->renderizarListagem()}
                </div>
                <div class='aba-pane' id='cadastro'>
                    {$this->renderizarFormulario()}
                </div>
            </div>
        </div>";
    }
    
    protected function renderizarListagem() {
        return "
        <div class='listagem-container'>
            <div class='acoes-superiores'>
                <input type='text' class='campo-pesquisa' placeholder='Pesquisar...' id='pesquisa-{$this->entidade}'>
                <button type='button' class='btn btn-novo' onclick='formManager.novoRegistro()'>➕ Novo</button>
            </div>
            <div class='tabela-container'>
                <table class='tabela-dados'>
                    <thead>
                        <tr>
                            <th>Ações</th>
                            <th>Código</th>
                            <th>Nome</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id='dados-{$this->entidade}'>
                        <tr>
                            <td colspan='4' class='sem-dados'>Nenhum registro encontrado</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>";
    }
    
    protected function renderizarFormulario() {
        $camposHTML = "";
        foreach ($this->campos as $campo) {
            $camposHTML .= $this->renderizarCampo($campo);
        }
        
        return "
        <form id='form-{$this->entidade}' class='form-cadastro' onsubmit='return formManager.salvar(event)'>
            <input type='hidden' id='id-{$this->entidade}' name='id'>
            <div class='campos-container'>
                {$camposHTML}
            </div>
            <div class='acoes-form'>
                <button type='submit' class='btn btn-salvar'>💾 Salvar</button>
                <button type='button' class='btn btn-cancelar' onclick='formManager.cancelar()'>❌ Cancelar</button>
            </div>
        </form>";
    }
    
    protected function renderizarCampo($campo) {
        $required = isset($campo['obrigatorio']) && $campo['obrigatorio'] ? 'required' : '';
        $maxlength = isset($campo['tamanho_maximo']) ? "maxlength='{$campo['tamanho_maximo']}'" : '';
        
        return "
        <div class='input-group'>
            <label for='{$campo['nome']}'>{$campo['label']}</label>
            <input type='{$campo['tipo']}' 
                   id='{$campo['nome']}' 
                   name='{$campo['nome']}' 
                   {$required} 
                   {$maxlength}
                   class='input-field'>
        </div>";
    }
}
?>