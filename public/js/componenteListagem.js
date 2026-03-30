(function () {

  // ============================================================
  // UTILITÁRIOS
  // ============================================================

  function setIdValue(entidade, id) {
    const form = document.getElementById(`form-${entidade}`);
    if (!form) return;
    const idField = form.querySelector('[name="id"], [name="ID"]');
    if (idField) {
      idField.value = id;
    }
  }

  function fetchAndSetNextId(entidade) {
    fetch(`/${entidade}/proximoId`)
      .then(resp => resp.json())
      .then(data => {
        if (data.proximoId) {
          setIdValue(entidade, data.proximoId);
        } else {
          setIdValue(entidade, '');
        }
      })
      .catch(err => console.error('Erro ao buscar próximo ID:', err));
  }

  function clearForm(entidade) {
    const form = document.getElementById(`form-${entidade}`);
    if (!form) return;

    form.querySelectorAll('input, select, textarea').forEach(field => {
      // Não limpa o campo ID
      if (field.name && (field.name.toLowerCase() === 'id')) return;
      if (field.type === 'checkbox' || field.type === 'radio') {
        field.checked = false;
      } else {
        field.value = '';
      }
    });
  }

  // ============================================================
  // INICIALIZAÇÃO DA LISTAGEM (FILTRO + PAGINAÇÃO)
  // ============================================================

  function initListagem(container) {
    setTimeout(() => {
      let table = container.querySelector('.erp-table');
      let inputs = container.querySelectorAll('.erp-filter-input');
      const pageSize = parseInt(container.dataset.pageSize || '10');

      function getCurrentPage() {
        const p = parseInt(container.dataset.page || '1');
        return isNaN(p) ? 1 : p;
      }

      function setCurrentPage(p) {
        container.dataset.page = String(p);
      }

      function rowMatchesAllFilters(row) {
        const cells = row.cells;
        for (let i = 0; i < inputs.length; i++) {
          const val = (inputs[i].value || '').toLowerCase().trim();
          if (val === '') continue;
          const cell = cells[i];
          const text = (cell ? (cell.textContent || '') : '').toLowerCase();
          if (!text.includes(val)) return false;
        }
        return true;
      }

      function computeMatchedRows() {
        const rows = Array.from(table.querySelectorAll('tbody tr'));
        rows.forEach(r => {
          if (rowMatchesAllFilters(r)) {
            r.classList.remove('filtered-out');
          } else {
            r.classList.add('filtered-out');
          }
        });
        return rows.filter(r => !r.classList.contains('filtered-out'));
      }

      function updatePaginationControls(totalMatched) {
        const pagination = container.querySelector('.erp-pagination');
        if (!pagination) return;

        const totalPages = Math.max(1, Math.ceil(totalMatched / pageSize));
        const currentPage = getCurrentPage();

        const info = pagination.querySelector('.erp-pagination-info');
        if (info) {
          info.textContent = `Total de ${totalMatched} registros • Página ${currentPage} de ${totalPages}`;
        }

        const controls = pagination.querySelector('.erp-pagination-controls');
        if (controls) {
          controls.innerHTML = '';

          if (currentPage > 1) {
            const prevBtn = document.createElement('button');
            prevBtn.className = 'erp-page-btn erp-page-prev';
            prevBtn.dataset.page = String(currentPage - 1);
            prevBtn.innerHTML = '&laquo;';
            prevBtn.setAttribute('aria-label', 'Página anterior');
            controls.appendChild(prevBtn);
          }

          controls.appendChild(createPageButton(1, currentPage));

          if (totalPages <= 7) {
            for (let p = 2; p < totalPages; p++) {
              controls.appendChild(createPageButton(p, currentPage));
            }
          } else {
            if (currentPage <= 4) {
              for (let p = 2; p <= 5; p++) {
                controls.appendChild(createPageButton(p, currentPage));
              }
              controls.appendChild(createEllipsis());
            } else if (currentPage >= totalPages - 3) {
              controls.appendChild(createEllipsis());
              for (let p = totalPages - 4; p < totalPages; p++) {
                controls.appendChild(createPageButton(p, currentPage));
              }
            } else {
              controls.appendChild(createEllipsis());
              for (let p = currentPage - 1; p <= currentPage + 1; p++) {
                controls.appendChild(createPageButton(p, currentPage));
              }
              controls.appendChild(createEllipsis());
            }
          }

          if (totalPages > 1) {
            controls.appendChild(createPageButton(totalPages, currentPage));
          }

          if (currentPage < totalPages) {
            const nextBtn = document.createElement('button');
            nextBtn.className = 'erp-page-btn erp-page-next';
            nextBtn.dataset.page = String(currentPage + 1);
            nextBtn.innerHTML = '&raquo;';
            nextBtn.setAttribute('aria-label', 'Próxima página');
            controls.appendChild(nextBtn);
          }
        }

        function createPageButton(page, current) {
          const btn = document.createElement('button');
          btn.className = 'erp-page-btn' + (page === current ? ' active' : '');
          btn.dataset.page = String(page);
          btn.textContent = String(page);
          btn.setAttribute('aria-label', 'Página ' + page);
          return btn;
        }

        function createEllipsis() {
          const span = document.createElement('span');
          span.className = 'erp-page-ellipsis';
          span.textContent = '...';
          span.setAttribute('aria-hidden', 'true');
          return span;
        }
      }

      function renderPage(page) {
        const allRows = Array.from(table.querySelectorAll('tbody tr'));
        allRows.forEach(r => r.style.display = 'none');

        const matched = computeMatchedRows();
        const totalMatched = matched.length;
        const totalPages = Math.max(1, Math.ceil(totalMatched / pageSize));

        if (page < 1) page = 1;
        if (page > totalPages) page = totalPages;

        const start = (page - 1) * pageSize;
        const end = start + pageSize;

        matched.forEach((row, index) => {
          if (index >= start && index < end) {
            row.style.display = '';
          } else {
            row.style.display = 'none';
          }
        });

        container.querySelectorAll('.erp-page-btn').forEach(btn => {
          const btnPage = parseInt(btn.dataset.page);
          btn.classList.toggle('active', !isNaN(btnPage) && btnPage === page);
        });

        setCurrentPage(page);
        updatePaginationControls(totalMatched);
      }

      inputs.forEach(input => {
        input.addEventListener('input', () => {
          renderPage(1);
        });
      });

      container.addEventListener('click', e => {
        const btn = e.target.closest('.erp-page-btn');
        if (btn && btn.dataset.page) {
          const page = parseInt(btn.dataset.page);
          if (!isNaN(page)) {
            renderPage(page);
          }
        }
      });

      container.addEventListener('list:reloaded', () => {
        table = container.querySelector('.erp-table');
        inputs = container.querySelectorAll('.erp-filter-input');
        renderPage(1);
      });

      renderPage(getCurrentPage());
    }, 50);
  }

  // ============================================================
  // EVENTOS GLOBAIS
  // ============================================================

  document.addEventListener('click', e => {
    // Botão RELOAD
    const reloadBtn = e.target.closest('[id^=btn-reload-]');
    if (reloadBtn) {
      const entidade = reloadBtn.id.replace('btn-reload-', '');
      const container = document.querySelector(`#erp-list-${entidade}`);
      if (!container) {
        console.warn(`Nenhum container encontrado para entidade ${entidade}`);
        return;
      }

      const tableContainer = container.querySelector('.erp-table-container');
      if (tableContainer) tableContainer.classList.add('loading');

      fetch(`/reload${entidade.charAt(0).toUpperCase() + entidade.slice(1)}`)
        .then(resp => resp.json())
        .then(data => {
          const currentTbody = container.querySelector('tbody');
          if (currentTbody && data.tbody) {
            currentTbody.outerHTML = data.tbody;
          }

          const currentPagination = container.querySelector('.erp-pagination');
          if (currentPagination && data.pagination) {
            currentPagination.outerHTML = data.pagination;
          }

          initListagem(container);
          container.dispatchEvent(new CustomEvent('list:reloaded'));
        })
        .catch(err => console.error('Erro ao recarregar:', err))
        .finally(() => setTimeout(() => {
          if (tableContainer) tableContainer.classList.remove('loading');
        }, 200));
    }

    // Botão ADICIONAR
    const addBtn = e.target.closest('[id^=btn-add-]');
    if (addBtn) {
      const entidade = addBtn.id.replace('btn-add-', '');
      clearForm(entidade);
      const container = document.querySelector(`#erp-list-${entidade}`);
      if (container) {
        container.querySelectorAll('tbody tr.selected').forEach(r => r.classList.remove('selected'));
      }
      fetchAndSetNextId(entidade);
    }

    // Botão EXCLUIR (usa customConfirm do utils.js)
    const deleteBtn = e.target.closest('[id^=btn-delete-]');
    if (deleteBtn) {
      const entidade = deleteBtn.id.replace('btn-delete-', '');
      const container = document.querySelector(`#erp-list-${entidade}`);
      if (!container) {
        console.warn(`Nenhum container encontrado para entidade ${entidade}`);
        return;
      }

      const selected = container.querySelector('tbody tr.selected');
      if (!selected) {
        customAlert('Atenção', 'Nenhum registro selecionado.', null, 'warning');
        return;
      }

      const id = selected.dataset.id;
      customConfirm(
        'Confirmar exclusão',
        `Deseja realmente excluir o registro #${id}?`,
        () => {
          fetch(`/${entidade}/delete/${id}`, { method: 'DELETE' })
            .then(resp => resp.json())
            .then(data => {
              if (data.success) {
                customAlert('Sucesso', `Registro #${id} excluído com sucesso!`, () => {
                  selected.remove(); // remove a linha da tabela
                }, 'success');
              } else {
                customAlert('Erro', 'Não foi possível excluir o registro.', null, 'danger');
              }
            })
            .catch(err => {
              console.error('Erro ao excluir:', err);
              customAlert('Erro', 'Ocorreu um erro inesperado ao excluir.', null, 'danger');
            });
        }
      );
    }

    // Seleção de linha e preenchimento do formulário
    const tr = e.target.closest('.erp-listagem-container tbody tr');
    if (tr && !e.target.closest('input, button, a')) {
      const tbody = tr.closest('tbody');
      tbody.querySelectorAll('tr.selected').forEach(r => r.classList.remove('selected'));
      tr.classList.add('selected');

      const id = tr.dataset.id;
      const container = tr.closest('.erp-listagem-container');
      const entidade = container?.dataset?.entidade || '';

      const registros = window[entidade + 's'];
      const registro = registros?.find(r => r.ID == id || r.id == id);

      if (registro) {
        console.log(`${entidade} selecionado:`, registro);

        // Preenche os campos do formulário
        Object.keys(registro).forEach(campo => {
          const nomeNormalizado = campo.toLowerCase();
          const inputs = document.querySelectorAll(`#form-${entidade} [name="${nomeNormalizado}"]`);
          inputs.forEach(input => {
            input.value = registro[campo] ?? '';
          });
        });

        // Atualiza o campo ID (caso exista)
        setIdValue(entidade, id);
      }
    }
  });

  // ============================================================
  // ORDENAÇÃO POR COLUNA
  // ============================================================

  document.querySelectorAll('.erp-listagem-container .erp-table thead tr:first-child th')
    .forEach((th, colIndex) => {
      th.style.cursor = 'pointer';
      th.addEventListener('click', () => {
        const container = th.closest('.erp-listagem-container');
        const table = container.querySelector('.erp-table');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        const currentOrder = th.dataset.order || 'none';
        const newOrder = currentOrder === 'asc' ? 'desc' : 'asc';
        th.dataset.order = newOrder;

        table.querySelectorAll('th').forEach(otherTh => {
          if (otherTh !== th) {
            otherTh.dataset.order = 'none';
            otherTh.querySelector('.sort-icon')?.remove();
          }
        });

        th.querySelector('.sort-icon')?.remove();
        const icon = document.createElement('i');
        icon.className = 'sort-icon fa-solid ' + (newOrder === 'asc' ? 'fa-sort-up' : 'fa-sort-down');
        th.appendChild(icon);

        rows.sort((a, b) => {
          const aText = (a.cells[colIndex]?.textContent || '').trim();
          const bText = (b.cells[colIndex]?.textContent || '').trim();
          const aVal = parseFloat(aText.replace(',', '.'));
          const bVal = parseFloat(bText.replace(',', '.'));
          const isNumeric = !isNaN(aVal) && !isNaN(bVal);

          return isNumeric
            ? (newOrder === 'asc' ? aVal - bVal : bVal - aVal)
            : (newOrder === 'asc' ? aText.localeCompare(bText) : bText.localeCompare(aText));
        });

        rows.forEach(r => tbody.appendChild(r));
        container.dispatchEvent(new CustomEvent('list:reloaded'));
      });
    });

  // ============================================================
  // INICIALIZA TODAS AS LISTAGENS APÓS DOM CARREGADO
  // ============================================================

  function initAllListagens() {
    document.querySelectorAll('.erp-listagem-container').forEach(container => {
      if (!container.dataset.initialized) {
        initListagem(container);
        container.dataset.initialized = 'true';
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAllListagens);
  } else {
    initAllListagens();
  }

  // ============================================================
  // DROPDOWN
  // ============================================================

  document.addEventListener('click', e => {
    const toggle = e.target.closest('.erp-dropdown-toggle');
    const dropdown = e.target.closest('.erp-dropdown');
    if (toggle && dropdown) {
      dropdown.classList.toggle('open');
    } else {
      document.querySelectorAll('.erp-dropdown.open').forEach(dd => dd.classList.remove('open'));
    }
  });

  // ============================================================
  // MODAL DE TEXTO COMPLETO
  // ============================================================

  document.addEventListener('click', e => {
    const el = e.target;
    if (el.classList.contains('cell-text')) {
      const td = el.closest('td');
      const tr = td.closest('tr');
      const table = tr.closest('table');
      const colIndex = Array.from(tr.cells).indexOf(td);

      const th = table.querySelector(`thead tr:first-child th:nth-child(${colIndex + 1})`);
      const fieldName = th ? th.textContent.trim() : 'Campo';

      const text = el.getAttribute('title') || el.textContent;

      document.getElementById('erp-fulltext-title').textContent = fieldName;
      document.getElementById('erp-fulltext-body').textContent = text;

      const modal = new bootstrap.Modal(document.getElementById('erp-fulltext-modal'), {
        backdrop: false,
        keyboard: true
      });
      modal.show();
    }
  });

})();