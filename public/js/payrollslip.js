document.addEventListener('DOMContentLoaded', function () {
    const filterYear = document.getElementById('filterYear');
    const filterMonth = document.getElementById('filterMonth');
    const payrollTableBody = document.querySelector('#payrollTable tbody');
    const payrollTitle = document.getElementById('payrollTitle');

    function fetchFilteredPayrolls() {
        const year = filterYear.value;
        const month = filterMonth.value;

        fetch(`{{ route('payrolls.filter') }}?year=${year}&month=${month}`)
            .then(res => res.json())
            .then(data => {
                payrollTableBody.innerHTML = '';
                if (!data || data.length === 0) {
                    payrollTableBody.innerHTML = `<tr><td colspan="9" class="text-center text-muted">No payroll data available.</td></tr>`;
                    payrollTitle.innerText = '(No data)';
                    return;
                }

                data.forEach(p => {
                    const payrollDate = new Date(p.payroll_month).toLocaleString('default', { month: 'long', year: 'numeric' });
                    const generatedDate = p.generated_at ? new Date(p.generated_at).toLocaleString('en-IN', { day:'2-digit', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit', hour12:true }) : 'N/A';

                    payrollTableBody.innerHTML += `
                        <tr>
                            <td>${p.employee_code || 'N/A'}</td>
                            <td>${p.employee_name || 'N/A'}</td>
                            <td>${payrollDate}</td>
                            <td>${generatedDate}</td>
                            <td>₹${Number(p.gross_amount || 0).toLocaleString('en-IN', {minimumFractionDigits:2})}</td>
                            <td>₹${Number(p.deductions || 0).toLocaleString('en-IN', {minimumFractionDigits:2})}</td>
                            <td>₹${Number(p.net_amount || 0).toLocaleString('en-IN', {minimumFractionDigits:2})}</td>
                            <td><span class="badge bg-${p.status=='PAID'?'success':(p.status=='FINALIZED'?'primary':'secondary')}">${p.status}</span></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-dark">View</a>
                                <a href="#" class="btn btn-sm btn-outline-secondary">Download</a>
                            </td>
                        </tr>`;
                });

                const monthName = new Date(data[0].payroll_month).toLocaleString('default', { month:'long' });
                payrollTitle.innerText = `(Showing data for ${monthName} ${year})`;
            })
            .catch(err => {
                console.error('Error fetching payrolls:', err);
                payrollTableBody.innerHTML = `<tr><td colspan="9" class="text-center text-danger">Failed to load data.</td></tr>`;
            });
    }

    filterYear.addEventListener('change', fetchFilteredPayrolls);
    filterMonth.addEventListener('change', fetchFilteredPayrolls);

    // CSV Export
    document.getElementById('exportCsv').addEventListener('click', function() {
        let table = document.getElementById('payrollTable');
        let rows = Array.from(table.querySelectorAll('tr'));
        let csvContent = rows.map(row => Array.from(row.querySelectorAll('th, td')).map(cell => `"${cell.innerText}"`).join(',')).join('\n');
        let blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        let url = URL.createObjectURL(blob);
        let a = document.createElement('a');
        a.href = url;
        a.download = `payroll_${filterMonth.value || 'all'}_${filterYear.value || 'all'}.csv`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    });
});