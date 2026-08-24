(function () {
    var modalHtml =
        '<div class="modal fade" id="iconPickerModal" tabindex="-1" aria-hidden="true">' +
        '  <div class="modal-dialog modal-lg modal-dialog-scrollable">' +
        '    <div class="modal-content">' +
        '      <div class="modal-header">' +
        '        <h5 class="modal-title">Choisir une icône</h5>' +
        '        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' +
        '      </div>' +
        '      <div class="modal-body">' +
        '        <input type="text" class="form-control mb-3" id="iconPickerSearch" placeholder="Rechercher... (ex: camera, code, heart)">' +
        '        <div id="iconPickerGrid" class="icon-picker-grid"></div>' +
        '      </div>' +
        '    </div>' +
        '  </div>' +
        '</div>';

    var activeTarget = null;

    function renderGrid(filter) {
        var grid = document.getElementById('iconPickerGrid');
        var query = (filter || '').toLowerCase().trim();
        var matches = FA4_ICONS.filter(function (icon) {
            return !query || icon.indexOf(query) !== -1;
        });
        grid.innerHTML = matches.slice(0, 300).map(function (icon) {
            return '<button type="button" class="icon-picker-item" data-icon="' + icon + '" title="' + icon + '">' +
                '<i class="fa ' + icon + '"></i><span>' + icon.replace('fa-', '') + '</span>' +
                '</button>';
        }).join('');
        if (matches.length === 0) {
            grid.innerHTML = '<p class="text-muted">Aucune icône ne correspond.</p>';
        }
    }

    function setValue(input, icon) {
        input.value = icon;
        var preview = input.parentElement.querySelector('.icon-preview');
        if (preview) {
            preview.className = 'icon-preview fa ' + icon;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (!document.getElementById('iconPickerModal')) {
            document.body.insertAdjacentHTML('beforeend', modalHtml);
        }
        var modalEl = document.getElementById('iconPickerModal');
        var bsModal = new bootstrap.Modal(modalEl);

        document.getElementById('iconPickerSearch').addEventListener('input', function (e) {
            renderGrid(e.target.value);
        });

        document.getElementById('iconPickerGrid').addEventListener('click', function (e) {
            var btn = e.target.closest('.icon-picker-item');
            if (!btn || !activeTarget) return;
            setValue(activeTarget, btn.dataset.icon);
            bsModal.hide();
        });

        document.querySelectorAll('.icon-picker-input').forEach(function (input) {
            if (!input.parentElement.querySelector('.icon-preview')) {
                var preview = document.createElement('span');
                preview.className = 'icon-preview fa ' + (input.value || 'fa-question');
                input.insertAdjacentElement('afterend', preview);
            }
            if (!input.parentElement.querySelector('.icon-picker-btn')) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'btn btn-outline-secondary btn-sm icon-picker-btn mt-2';
                btn.textContent = 'Choisir une icône';
                btn.addEventListener('click', function () {
                    activeTarget = input;
                    document.getElementById('iconPickerSearch').value = '';
                    renderGrid('');
                    bsModal.show();
                });
                input.insertAdjacentElement('afterend', btn);
            }
        });
    });
})();
