/**
 * Isi <tbody> dari array data.
 * columns: [{ key: 'name' }, { render: (row) => string | Node }]
 * String selalu lewat textContent (anti-XSS); gunakan Node (mis. badge()) untuk tampilan khusus.
 */
export function renderRows(tbody, rows, columns, emptyText = 'Belum ada data.') {
    const frag = document.createDocumentFragment();

    if (rows.length === 0) {
        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.colSpan = columns.length;
        td.className = 'text-center text-secondary py-4';
        td.textContent = emptyText;
        tr.appendChild(td);
        frag.appendChild(tr);
    }

    rows.forEach((row) => {
        const tr = document.createElement('tr');
        columns.forEach((col) => {
            const td = document.createElement('td');
            const value = col.render ? col.render(row) : row[col.key];
            if (value instanceof Node) td.appendChild(value);
            else td.textContent = value ?? '-';
            tr.appendChild(td);
        });
        frag.appendChild(tr);
    });

    tbody.replaceChildren(frag);
}

export function badge(text, className = 'text-bg-secondary') {
    const span = document.createElement('span');
    span.className = `badge ${className}`;
    span.textContent = text;
    return span;
}
