document.addEventListener('click', function (e) {
    var el = e.target.closest && e.target.closest('.cfb-view-link');
    if (!el) return;
    e.preventDefault();
    var id = el.getAttribute('data-id');
    if (!id) return;
    var nonce = (window.CFB_ADMIN && window.CFB_ADMIN.nonce) || (typeof CFB_ADMIN !== 'undefined' && CFB_ADMIN.nonce) || '';
    var ajaxUrl = (window.CFB_ADMIN && CFB_ADMIN.ajax_url) || (typeof CFB_ADMIN !== 'undefined' && CFB_ADMIN.ajax_url) || window.ajaxurl || '/wp-admin/admin-ajax.php';
    var form = new FormData();
    form.append('action', 'cfb_get_submission');
    form.append('id', id);
    form.append('nonce', nonce);
    fetch(ajaxUrl, { method: 'POST', body: form, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            if (!json || !json.success) {
                alert((json && json.data && json.data.message) || 'Could not load submission');
                return;
            }
            showCfbModal(json.data);
        }).catch(function () { alert('Could not load submission'); });
});

function showCfbModal(data) {
    // remove existing
    var existing = document.getElementById('cfb-modal-backdrop');
    if (existing) existing.remove();
    var backdrop = document.createElement('div');
    backdrop.id = 'cfb-modal-backdrop';
    backdrop.className = 'cfb-modal-backdrop';
    var modal = document.createElement('div');
    modal.className = 'cfb-modal';
    var close = document.createElement('button');
    close.className = 'cfb-close';
    close.textContent = 'Close';
    close.onclick = function () { backdrop.remove(); };
    var title = document.createElement('h2');
    title.textContent = data.title || ('Submission ' + data.id);
    modal.appendChild(close);
    modal.appendChild(title);
    var meta = data.meta || {};
    var table = document.createElement('table');
    var thead = document.createElement('thead');
    thead.innerHTML = '<tr><th>Field</th><th>Value</th></tr>';
    table.appendChild(thead);
    var tbody = document.createElement('tbody');
    Object.keys(meta).forEach(function (k) {
        var tr = document.createElement('tr');
        var td1 = document.createElement('td'); td1.textContent = k; tr.appendChild(td1);
        var td2 = document.createElement('td'); td2.textContent = meta[k]; tr.appendChild(td2);
        tbody.appendChild(tr);
    });
    table.appendChild(tbody);
    modal.appendChild(table);
    backdrop.appendChild(modal);
    document.body.appendChild(backdrop);
}
