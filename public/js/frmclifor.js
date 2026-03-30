/**
 * /js/frmCliFor.js
 * Lógica de manipulação de abas, formulário e listagem da entidade Cliente/Fornecedor (MVC + rotas).
 */
$(function() {
    const entidade = 'clifor';
    let emEdicao = false; // flag para bloquear listagem e excluir durante edição

    /* -----------------------------
        Funções utilitárias
    ----------------------------- */
    const abrirCadastro = () => {
        const tabElement = document.getElementById('cadastro-clifor-tab');
        if (tabElement) new bootstrap.Tab(tabElement).show();
        $('#btn-save-' + entidade).prop('disabled', false);
        $('#btn-cancel-' + entidade).prop('disabled', false);
        $('#btn-delete-' + entidade).prop('disabled', true);
        emEdicao = true;
    };

    const abrirListagem = () => {
        const tabElement = document.getElementById('listagem-clifor-tab');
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
	// ✏️ Alterar (DEBUG VERSION)
	$('#btn-edit-' + entidade).off('click').on('click', function() {
		console.log("🟡 BOTÃO ALTERAR CLICADO!");
		
		const ids = getSelectedIds();
		console.log("📌 IDs selecionados:", ids);
		console.log("📌 Quantidade de IDs:", ids.length);
		
		if (ids.length !== 1) {
			console.log("❌ ERRO: Precisa selecionar exatamente 1 registro");
			$('#customAlertTitle').text('Atenção');
			$('#customAlertMessage').text('Selecione exatamente um cliente/fornecedor para alterar.');
			$('#customAlertModal').modal('show');
			return;
		}
		
		const id = ids[0];
		console.log("🔍 ID selecionado para buscar:", id);
		
		// Teste a URL antes de fazer o fetch
		const url = `/clifor/get/${id}`;
		console.log("🌐 URL que será chamada:", url);
		
		fetch(url)
			.then(resp => {
				console.log("📡 Resposta recebida. Status:", resp.status);
				console.log("📡 OK?", resp.ok);
				return resp.json();
			})
			.then(data => {
				console.log("✅ Dados recebidos:", data);
				console.log("📊 Tamanho dos dados:", Object.keys(data).length);
				
				if (Object.keys(data).length === 0) {
					console.log("⚠️ ATENÇÃO: Dados vazios recebidos!");
				}
				
				limparFormulario();
				preencherFormulario(data);
				abrirCadastro();
			})
			.catch((error) => {
				console.error("❌ ERRO no fetch:", error);
				$('#customAlertTitle').text('Erro');
				$('#customAlertMessage').text('Não foi possível carregar os dados.');
				$('#customAlertModal').modal('show');
			});
	});

    // 🔄 Reload
    $('#btn-reload-' + entidade).off('click').on('click', function() {
        const $container = $('#erp-list-' + entidade);
        $container.addClass('loading');
        $.get(`/reloadCliFor`, function(response) {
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
    $('#btn-save-' + entidade).off('click').on('click', function() {
        const dados = $(`#form-${entidade}`).serialize(); // coleta dados do form
        $.post(`/clifor/salvar`, dados)
            .done((resp) => {
                if (resp.success) {
                    // 🔹 Abre modal de sucesso
                    $('#erp-success-message').text(resp.message || 'Registro salvo com sucesso!');
                    var modal = new bootstrap.Modal(document.getElementById('erp-success-modal'));
                    modal.show();

                    abrirListagem();
                    $('#btn-reload-' + entidade).trigger('click');
                    $('#btn-save-' + entidade).prop('disabled', true);
                    $('#btn-cancel-' + entidade).prop('disabled', true);
                    $('#btn-delete-' + entidade).prop('disabled', false);
                    emEdicao = false;
                } else {
                    // 🔹 Abre modal de erro com detalhe dinâmico
                    $('#erp-error-message').text(resp.message || 'Não foi possível salvar o registro.');
                    $('#erp-error-detail').text('Motivo: ' + (resp.detail || 'Erro desconhecido.'));
                    var errorModal = new bootstrap.Modal(document.getElementById('erp-error-modal'));
                    errorModal.show();
                }
            })
            .fail((xhr) => {
                // 🔹 Abre modal de erro em falha de requisição
                $('#erp-error-message').text('Não foi possível salvar o registro.');
                $('#erp-error-detail').text('Motivo: ' + (xhr.statusText || 'Falha na comunicação com o servidor.'));
                var errorModal = new bootstrap.Modal(document.getElementById('erp-error-modal'));
                errorModal.show();
            });
    });

    // Cancelar
    $('#btn-cancel-' + entidade).off('click').on('click', function() {
        abrirListagem();
        limparFormulario();
        $('#btn-save-' + entidade).prop('disabled', true);
        $('#btn-cancel-' + entidade).prop('disabled', true);
        $('#btn-delete-' + entidade).prop('disabled', false);
        emEdicao = false;
    });
});