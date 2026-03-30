// public/js/componenteFormulario.js
// Lógica genérica para qualquer formulário ERP + barra de ações global
console.log(">>> componenteFormulario.js carregado <<<");


document.addEventListener("DOMContentLoaded", () => {
    console.log("componenteFormulario.js inicializado");
    const form = document.querySelector("[id^='form-']");
    console.log("Form encontrado:", form);
	if (!form) {
		console.warn("Nenhum form encontrado no DOM ainda.");
		return;
	}

    const entidade = form.id.replace("form-", "");

    // Botões globais da barra de ações
    const btnAdd    = document.getElementById("btn-add-"    + entidade);
    const btnEdit   = document.getElementById("btn-edit-"   + entidade);
    const btnDelete = document.getElementById("btn-delete-" + entidade);
    const btnReload = document.getElementById("btn-reload-" + entidade);
    const btnSave   = document.getElementById("btn-save-"   + entidade);
    const btnCancel = document.getElementById("btn-cancel-" + entidade);

    /* -----------------------------
        Funções utilitárias
    ----------------------------- */
    function habilitarSalvarCancelar() {
        if (btnSave)   btnSave.disabled   = false;
        if (btnCancel) btnCancel.disabled = false;
    }

    function resetarSalvarCancelar() {
        if (btnSave)   btnSave.disabled   = true;
        if (btnCancel) btnCancel.disabled = true;
    }

    /* -----------------------------
        Eventos da barra global
    ----------------------------- */
    if (btnAdd) {
        btnAdd.addEventListener("click", () => {
            form.reset();
            habilitarSalvarCancelar();
            form.dataset.mode = "add";
            console.log(`[ACTIONS] Adicionar ${entidade}`);

            // 🔹 dispara evento customizado
            document.dispatchEvent(new CustomEvent("adicionar-" + entidade));
        });
    }

    if (btnEdit) {
        btnEdit.addEventListener("click", () => {
            habilitarSalvarCancelar();
            form.dataset.mode = "edit";
            console.log(`[ACTIONS] Editar ${entidade}`);

            // 🔹 dispara evento customizado
            document.dispatchEvent(new CustomEvent("editar-" + entidade));
        });
    }

    if (btnDelete) {
        btnDelete.addEventListener("click", () => {
            console.log(`[ACTIONS] Excluir ${entidade}`);
            document.dispatchEvent(new CustomEvent("excluir-" + entidade));
        });
    }

    if (btnReload) {
        btnReload.addEventListener("click", () => {
            console.log(`[ACTIONS] Reload ${entidade}`);
            document.dispatchEvent(new CustomEvent("reload-" + entidade));
        });
    }

    /* -----------------------------
        Eventos de salvar/cancelar
    ----------------------------- */
    if (btnSave) {
        btnSave.addEventListener("click", () => {
            form.requestSubmit();
            resetarSalvarCancelar();
            delete form.dataset.mode;
        });
    }

    if (btnCancel) {
        btnCancel.addEventListener("click", () => {
            form.reset();
            resetarSalvarCancelar();
            delete form.dataset.mode;
        });
    }

    /* -----------------------------
        Intercepta submit do formulário
    ----------------------------- */
    form.addEventListener("submit", e => {
        e.preventDefault();
        console.log(`[FORM ${entidade}] submit interceptado. Modo: ${form.dataset.mode || "?"}`);

        // Aqui você pode disparar AJAX ou outra lógica de persistência
        resetarSalvarCancelar();
    });

    // Expondo funções para uso externo
    window.formUtils = { habilitarSalvarCancelar, resetarSalvarCancelar };
});