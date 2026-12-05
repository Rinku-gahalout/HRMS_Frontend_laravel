document.getElementById('attendance-search')?.addEventListener('input', function(e) {
    const q = e.target.value.trim().toLowerCase();
    const rows = document.querySelectorAll('#attendance-table tbody tr');
    rows.forEach(r => {
        const text = r.innerText.toLowerCase();
        r.style.display = text.includes(q) ? '' : 'none';
    });
});
function downloadCSV(){
    const rows = Array.from(document.querySelectorAll('#attendance-table thead tr, #attendance-table tbody tr'))
        .filter(r => r.style.display !== 'none');
    if (!rows.length) return alert('No rows to export');
    const csv = rows.map(r => {
        const cells = Array.from(r.querySelectorAll('th, td'));
        return cells.map(c => `"${c.innerText.replace(/"/g,'""').trim()}"`).join(',');
    }).join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'attendance.csv';
    document.body.appendChild(a); a.click(); a.remove();
    URL.revokeObjectURL(url);
}