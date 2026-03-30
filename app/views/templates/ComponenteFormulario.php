<?php
// app/views/templates/ComponenteFormulario.php

class ComponenteFormulario {
    protected $entidade;
    protected $campos;
    protected $dados;

    public function __construct($entidade, $campos = [], $dados = []) {
        $this->entidade = $entidade;
        $this->campos   = $campos;
        $this->dados    = $dados;
    }

    public function render() {
        $camposHtml = '';
        foreach ($this->campos as $campo) {
            $camposHtml .= $this->renderCampo($campo);
        }

        return "
        <div class='erp-form-container'>
            <!-- Cabeçalho comentado para evitar redundância
            <div class='erp-form-header'>
                <h2 class='erp-form-title'>
                    <i class='fa-solid fa-edit'></i>
                    Cadastro de " . ucfirst($this->entidade) . "
                </h2>
            </div>
            -->

            <form id='form-{$this->entidade}' class='erp-form-body'>
                <input type='hidden' id='id-{$this->entidade}' name='id' 
                       value='" . htmlspecialchars($this->dados['id'] ?? '', ENT_QUOTES) . "'>

                <!-- Grid de duas colunas -->
                <div class='erp-form-grid'>
                    {$camposHtml}
                </div>
            </form>
        </div>";
    }

    protected function renderCampo($campo) {
        $required   = !empty($campo['obrigatorio']) ? 'required aria-required="true"' : '';
        $maxlength  = !empty($campo['tamanho_maximo']) ? "maxlength='{$campo['tamanho_maximo']}'" : '';
        $pattern    = !empty($campo['pattern']) ? "pattern='{$campo['pattern']}'" : '';
        $editMask   = !empty($campo['editmask']) ? "data-mask='{$campo['editmask']}'" : '';
        $tipo       = $campo['tipo'] ?? 'text';
        $nome       = $campo['nome'];
        $label      = $campo['label'] ?? ucfirst($nome);
        $valor      = htmlspecialchars($this->dados[$nome] ?? $campo['valor_padrao'] ?? '', ENT_QUOTES);
        $help       = !empty($campo['help']) ? "<small class='form-text text-muted'>{$campo['help']}</small>" : '';

        // 🔹 Se for textarea ou full-width, aplica classe extra
        $extraClass = ($tipo === 'textarea' || !empty($campo['full_width'])) ? ' full-width' : '';

        switch ($tipo) {
            case 'textarea':
                return "
                <div class='erp-form-group{$extraClass}'>
                    <label for='{$nome}' class='erp-form-label'>{$label}</label>
                    <textarea id='{$nome}' name='{$nome}' class='erp-form-textarea'
                              {$required} {$maxlength} placeholder='Digite {$label}'>" . $valor . "</textarea>
                    {$help}
                </div>";

            case 'select':
                $optionsHtml = '';
                foreach ($campo['opcoes'] ?? [] as $val => $text) {
                    $selected = ($valor == $val) ? 'selected' : '';
                    $optionsHtml .= "<option value='{$val}' {$selected}>{$text}</option>";
                }
                return "
                <div class='erp-form-group{$extraClass}'>
                    <label for='{$nome}' class='erp-form-label'>{$label}</label>
                    <select id='{$nome}' name='{$nome}' class='erp-form-select' {$required}>
                        {$optionsHtml}
                    </select>
                    {$help}
                </div>";

            case 'checkbox':
                $checked = !empty($valor) ? 'checked' : '';
                return "
                <div class='erp-form-group{$extraClass}'>
                    <div class='form-check'>
                        <input type='checkbox' id='{$nome}' name='{$nome}' class='form-check-input' {$checked}>
                        <label for='{$nome}' class='form-check-label'>{$label}</label>
                    </div>
                    {$help}
                </div>";

            case 'radio':
                $optionsHtml = '';
                foreach ($campo['opcoes'] ?? [] as $val => $text) {
                    $checked = ($valor == $val) ? 'checked' : '';
                    $optionsHtml .= "
                        <div class='form-check'>
                            <input type='radio' id='{$nome}_{$val}' name='{$nome}' value='{$val}' class='form-check-input' {$checked}>
                            <label for='{$nome}_{$val}' class='form-check-label'>{$text}</label>
                        </div>";
                }
                return "
                <div class='erp-form-group{$extraClass}'>
                    <label class='erp-form-label d-block'>{$label}</label>
                    {$optionsHtml}
                    {$help}
                </div>";

            default:
                return "
                <div class='erp-form-group{$extraClass}'>
                    <label for='{$nome}' class='erp-form-label'>{$label}</label>
                    <input type='{$tipo}' id='{$nome}' name='{$nome}' class='erp-form-input'
                           value='{$valor}' {$required} {$maxlength} {$pattern} {$editMask} placeholder='Digite {$label}'>
                    {$help}
                </div>";
        }
    }
}
?>