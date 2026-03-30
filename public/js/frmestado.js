/**
 * /js/frmEstado.js
 * Lógica de manipulação de abas, formulário e listagem da entidade estado (MVC + rotas).
 */
$(function() {
    const entidade = 'estado';
    let emEdicao = false; // flag para bloquear listagem e excluir durante edição

    /* -----------------------------
        Funções utilitárias
    ----------------------------- */
    const abrirCadastro = () => {
        const tabElement = document.getElementById('cadastro-tab');
        if (tabElement) new bootstrap.Tab(tabElement).show();
        $('#btn-save-estado').prop('disabled', false);
        $('#btn-cancel-estado').prop('disabled', false);
        $('#btn-delete-estado').prop('disabled', true);
        emEdicao = true;
    };

    const abrirListagem = () => {
        const tabElement = document.getElementById('listagem-tab');
        if (tabElement) new bootstrap.Tab(tabElement).show();
    };

    const limparFormulario = () => {
        const form = document.querySelector(`#form-${entidade}`);
        if (form) form.reset();
    };

    const preencherFormulario = (registro) => {
        Object.keys(registro).forEach(campo => {
            const nomeCampo = campo.toLowerCase();
            const inputs = document.querySelectorAll(`#form-${entidade} [name="${nomeCampo}"]`);
            if (inputs.length > 0) {
                inputs.forEach(input => {
                    if (input.type === 'number') {
                        input.value = registro[campo] != null ? Number(registro[campo]) : '';
                    } else {
                        input.value = registro[campo] ?? '';
                    }
                });
            }
        });
    };

    const getSelectedIds = () => {
        return $(`#erp-list-${entidade} tbody tr.selected`).map(function() {
            return $(this).data('id');
        }).get();
    };

    /* -----------------------------
        BOTÕES DA BARRA GLOBAL
    ----------------------------- */
    // ➕ Adicionar
    $('#btn-add-' + entidade).off('click').on('click', function() {
        abrirCadastro();
        limparFormulario();
    });

    // ✏️ Alterar
    $('#btn-edit-' + entidade).off('click').on('click', function() {
        const ids = getSelectedIds();
        if (ids.length !== 1) {
            $('#customAlertTitle').text('Atenção');
            $('#customAlertMessage').text('Selecione exatamente um estado para alterar.');
            $('#customAlertModal').modal('show');
            return;
        }
        const id = ids[0];
        fetch(`/estado/get/${id}`)
            .then(resp => resp.json())
            .then(data => {
                limparFormulario();
                preencherFormulario(data);
                abrirCadastro();
            })
            .catch(() => {
                $('#customAlertTitle').text('Erro');
                $('#customAlertMessage').text('Não foi possível carregar os dados.');
                $('#customAlertModal').modal('show');
            });
    });

    // 🔄 Reload
    $('#btn-reload-' + entidade).off('click').on('click', function() {
        const $container = $('#erp-list-' + entidade);
        $container.addClass('loading');
        $.get(`/reloadEstado`, function(response) {
            if (response.tbody) $container.find('tbody').replaceWith(response.tbody);
            if (response.pagination) $container.find('.erp-pagination').replaceWith(response.pagination);
        }, 'json')
        .fail(() => {
            $('#customAlertTitle').text('Erro');
            $('#customAlertMessage').text('Não foi possível recarregar a listagem.');
            $('#customAlertModal').modal('show');
        })
        .always(() => $container.removeClass('loading'));
    });

    /* -----------------------------
        BLOQUEIO DE SELEÇÃO NA LISTAGEM
    ----------------------------- */
    $('#erp-list-' + entidade).off('click', 'tbody tr').on('click', 'tbody tr', function(e) {
        if (emEdicao) {
            e.stopImmediatePropagation();
            $('#customAlertTitle').text('Atenção');
            $('#customAlertMessage').text('Finalize a edição atual (Salvar ou Cancelar) antes de selecionar outro registro.');
            $('#customAlertModal').modal('show');
            return;
        }
        $(this).toggleClass('selected');
    });

    /* -----------------------------
        BOTÕES EXTERNOS (Salvar/Cancelar)
    ----------------------------- */
    // Salvar
    $('#btn-save-estado').off('click').on('click', function() {
        const dados = $('#form-estado').serialize(); // coleta dados do form
        $.post(`/estado/salvar`, dados)
            .done((resp) => {
                if (resp.success) {
                    // 🔹 Abre modal de sucesso
                    $('#erp-success-message').text(resp.message || 'Registro salvo com sucesso!');
                    var modal = new bootstrap.Modal(document.getElementById('erp-success-modal'));
                    modal.show();

                    abrirListagem();
                    $('#btn-reload-' + entidade).trigger('click');
                    $('#btn-save-estado').prop('disabled', true);
                    $('#btn-cancel-estado').prop('disabled', true);
                    $('#btn-delete-estado').prop('disabled', false);
                    emEdicao = false;
                } else {
                    // 🔹 Abre modal de erro com detalhe dinâmico
                    $('#erp-error-message').text(resp.message || 'Não foi possível salvar o estado.');
                    $('#erp-error-detail').text('Motivo: ' + (resp.detail || 'Erro desconhecido.'));
                    var errorModal = new bootstrap.Modal(document.getElementById('erp-error-modal'));
                    errorModal.show();
                }
            })
            .fail((xhr) => {
                // 🔹 Abre modal de erro em falha de requisição
                $('#erp-error-message').text('Não foi possível salvar o estado.');
                $('#erp-error-detail').text('Motivo: ' + (xhr.statusText || 'Falha na comunicação com o servidor.'));
                var errorModal = new bootstrap.Modal(document.getElementById('erp-error-modal'));
                errorModal.show();
            });
    });

    // Cancelar
    $('#btn-cancel-estado').off('click').on('click', function() {
        abrirListagem();
        limparFormulario();
        $('#btn-save-estado').prop('disabled', true);
        $('#btn-cancel-estado').prop('disabled', true);
        $('#btn-delete-estado').prop('disabled', false);
        emEdicao = false;
    });
});