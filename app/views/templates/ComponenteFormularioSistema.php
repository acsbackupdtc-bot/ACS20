<?php
// app/views/templates/ComponenteFormularioSistema.php

class ComponenteFormularioSistema {
    protected $entidade;
    protected $campos;
    protected $dados;
    
    // CORREÇÃO: Construtor sem o [0]
    public function __construct($entidade, $campos = [], $dadosSistema = []) { 
        $this->entidade = $entidade;
        $this->campos = $campos;
        $this->dados = $dadosSistema; // ← CORREÇÃO AQUI
    }
    
    public function render() {
    // ✅ CORREÇÃO: Se $this->dados for array de arrays, pega o primeiro
    $dados = $this->dados;
    if (is_array($dados) && isset($dados[0]) && is_array($dados[0])) {
        $dados = $dados[0]; // Pega o primeiro registro do array
    }
    
    $mapaDados = [
        'nome'      => $dados['_ESC_Sistema'] ?? 'N/A',
        'n_serie'   => $dados['_ESC_nSerie'] ?? 'N/A',
        'empresa'   => $dados['_ESC_empresa'] ?? 'N/A',
        'cpf'       => $dados['_ESC_cgc'] ?? 'N/A',
        'endereco'  => $dados['_ESC_Endereco'] ?? 'N/A',
        'telefone'  => $dados['_ESC_Telefone'] ?? 'N/A',
        'bairro'    => $dados['_ESC_Bairro'] ?? 'N/A',
        'cidade'    => $dados['_ESC_cidade'] ?? 'N/A',
        'uf'        => $dados['_ESC_UF'] ?? 'N/A',
        'cep'       => $dados['_ESC_Cep'] ?? 'N/A',
        'criador'   => 'GEMINI Systems', 
    ];

    // ... resto do código permanece igual

        // HTML permanece igual
        return "
        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css'>

        <div class='erp-form-container meuPerfil-content p-4 md:p-8 bg-white shadow-xl rounded-lg'>
            
            <div class='erp-form-header border-b pb-4 mb-6'>
                <h2 class='erp-form-title text-3xl font-extrabold text-indigo-700 flex items-center'>
                    <i class='fas fa-user-circle mr-3'></i> 
                    Meu Perfil / Dados da Instalação
                </h2>
                <p class='erp-form-subtitle text-gray-500 mt-1'>Informações de licenciamento e detalhes do sistema (somente leitura).</p>
            </div>

            <div class='meuPerfilInput erp-form-body'>
                
                <div class='erp-form-section sistema mb-8 p-4 border rounded-md bg-indigo-50'>
                    <h3 class='erp-form-section-title text-xl font-semibold text-indigo-600 mb-4 flex items-center'>
                        <i class='fas fa-code-branch mr-2'></i>
                        Sistema
                    </h3>
                    
                    <div class='erp-form-grid grid grid-cols-1 md:grid-cols-2 gap-4'>
                        <div class='erp-form-group'>
                            <label id='labelCriador' for='inputCriador' class='erp-form-label block text-sm font-medium text-gray-700'>Criador</label>
                            <input type='text' 
                                        class='erp-form-input labelBD mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 p-2 cursor-default' 
                                        readonly 
                                        id='inputCriador' 
                                        value='{$mapaDados['criador']}'>
                        </div>

                        <div class='erp-form-group'>
                            <label id='labelNome' for='inputNome' class='erp-form-label block text-sm font-medium text-gray-700'>Nome do Sistema</label>
                            <input type='text' 
                                        class='erp-form-input labelBD mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 p-2 cursor-default' 
                                        readonly 
                                        id='inputNome' 
                                        value='{$mapaDados['nome']}'>
                        </div>
                    </div>
                </div>

                <div class='erp-form-section instalacao p-4 border rounded-md bg-gray-50'>
                    <h3 class='erp-form-section-title text-xl font-semibold text-gray-700 mb-4 flex items-center'>
                        <i class='fas fa-desktop mr-2'></i>
                        Detalhes da Instalação
                    </h3>

                    <div class='erp-form-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4'>
                        <div class='erp-form-group'>
                            <label id='labelNSerie' for='inputNSerie' class='erp-form-label block text-sm font-medium text-gray-700'>Nº de Série</label>
                            <input type='text' 
                                        class='erp-form-input labelBD mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 p-2 cursor-default' 
                                        readonly 
                                        id='inputNSerie' 
                                        value='{$mapaDados['n_serie']}'>
                        </div>

                        <div class='erp-form-group'>
                            <label id='labelEmpresa' for='inputEmpresa' class='erp-form-label block text-sm font-medium text-gray-700'>Empresa</label>
                            <input type='text' 
                                        class='erp-form-input labelBD mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 p-2 cursor-default' 
                                        readonly 
                                        id='inputEmpresa' 
                                        value='{$mapaDados['empresa']}'>
                        </div>

                        <div class='erp-form-group'>
                            <label id='labelCpf' for='inputCpf' class='erp-form-label block text-sm font-medium text-gray-700'>CGC/CPF</label>
                            <input type='text' 
                                        class='erp-form-input labelBD mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 p-2 cursor-default' 
                                        readonly 
                                        id='inputCpf' 
                                        value='{$mapaDados['cpf']}'>
                        </div>

                        <div class='erp-form-group md:col-span-2 lg:col-span-3'>
                            <label id='labelEndereco' for='inputEndereco' class='erp-form-label block text-sm font-medium text-gray-700'>Endereço</label>
                            <input type='text' 
                                        class='erp-form-input labelBD mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 p-2 cursor-default' 
                                        readonly 
                                        id='inputEndereco' 
                                        value='{$mapaDados['endereco']}'>
                        </div>

                        <div class='erp-form-group'>
                            <label id='labelTelefone' for='inputTelefone' class='erp-form-label block text-sm font-medium text-gray-700'>Telefone</label>
                            <input type='text' 
                                        class='erp-form-input labelBD mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 p-2 cursor-default' 
                                        readonly 
                                        id='inputTelefone' 
                                        value='{$mapaDados['telefone']}'>
                        </div>

                        <div class='erp-form-group'>
                            <label id='labelBairro' for='inputBairro' class='erp-form-label block text-sm font-medium text-gray-700'>Bairro</label>
                            <input type='text' 
                                        class='erp-form-input labelBD mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 p-2 cursor-default' 
                                        readonly 
                                        id='inputBairro' 
                                        value='{$mapaDados['bairro']}'>
                        </div>

                        <div class='erp-form-group'>
                            <label id='labelCidade' for='inputCidade' class='erp-form-label block text-sm font-medium text-gray-700'>Cidade</label>
                            <input type='text' 
                                        class='erp-form-input labelBD mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 p-2 cursor-default' 
                                        readonly 
                                        id='inputCidade' 
                                        value='{$mapaDados['cidade']}'>
                        </div>

                        <div class='erp-form-group'>
                            <label id='labelUf' for='inputUf' class='erp-form-label block text-sm font-medium text-gray-700'>UF</label>
                            <input type='text' 
                                        class='erp-form-input labelBD mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 p-2 cursor-default' 
                                        readonly 
                                        id='inputUf' 
                                        value='{$mapaDados['uf']}'>
                        </div>

                        <div class='erp-form-group'>
                            <label id='labelCep' for='inputCep' class='erp-form-label block text-sm font-medium text-gray-700'>CEP</label>
                            <input type='text' 
                                        class='erp-form-input labelBD mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100 p-2 cursor-default' 
                                        readonly 
                                        id='inputCep' 
                                        value='{$mapaDados['cep']}'>
                        </div>
                    </div>
                </div>
            </div>
        </div>";
    }
}