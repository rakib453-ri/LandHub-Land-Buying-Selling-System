// AJAX: retrieve matching approved lands as JSON.
let searchNumber = 0;
async function searchCustomerLands() {
    const current = ++searchNumber;
    const query = document.getElementById('search').value;
    const status = document.getElementById('searchStatus');
    status.textContent = 'Searching...';
    try {
        const response = await fetch('../control/customer_search_control.php?q=' + encodeURIComponent(query));
        if (!response.ok) throw new Error('Search failed');
        const rows = await response.json();
        if (current !== searchNumber) return;
        const results = document.getElementById('results');
        results.replaceChildren();
        for (const land of rows) {
            const tr = document.createElement('tr');
            for (const key of ['title', 'location', 'category', 'area', 'price']) {
                const td = document.createElement('td');
                td.textContent = land[key];
                tr.appendChild(td);
            }
            const td = document.createElement('td');
            const form = document.createElement('form');
            form.method = 'post';
            for (const [name, value] of [['token', document.getElementById('ajaxToken').value], ['id', land.id]]) {
                const input = document.createElement('input');
                input.type = 'hidden'; input.name = name; input.value = value;
                form.appendChild(input);
            }
            const message = document.createElement('input');
            message.name = 'message'; message.required = true; message.maxLength = 500;
            message.placeholder = 'I am interested'; message.setAttribute('aria-label', 'Purchase message');
            form.appendChild(message);
            const button = document.createElement('button');
            button.name = 'action'; button.value = 'request_land'; button.textContent = 'Send Request';
            form.appendChild(button); td.appendChild(form); tr.appendChild(td); results.appendChild(tr);
        }
        status.textContent = rows.length + ' result(s)';
    } catch (error) {
        if (current === searchNumber) status.textContent = 'Search unavailable. Refresh or log in again.';
    }
}
