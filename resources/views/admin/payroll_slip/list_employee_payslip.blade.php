@extends('admin.layouts.app')

@section('title', 'Employee Payroll Slip')

@section('content')
<div class="paycontainer mt-4">
    <h2 class="mb-4">
        Employee Payroll Slips
        <small id="payrollTitle">
            (Showing data for {{ \Carbon\Carbon::create()->month($month)->format('F') }} {{ $year }})
        </small>
    </h2>

    <!-- Controls -->
    <div class="d-flex justify-content-between mb-3">
        <div class="d-flex gap-2">
            <a href="{{ route('employee.salary') }}" class="btn btn-primary">Employee Salary</a>

            <select id="filterYear" class="form-select">
                @for ($y = now()->year; $y >= 2000; $y--)
                    <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>

            <select id="filterMonth" class="form-select">
                @foreach (range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                    </option>
                @endforeach
            </select>
        </div>

        <button id="exportCsv" class="btn btn-success">Export CSV</button>
    </div>

    <!-- Payroll Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle" id="payrollTable">
            <thead class="table-dark">
                <tr>
                    <th>Employee Code</th>
                    <th>Name</th>
                    <th>Payroll Month</th>
                    <th>Date Generated</th>
                    <th>Gross Amount</th>
                    <th>Deductions</th>
                    <th>Net Pay</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payrolls as $p)
                    <tr>
                        <td>{{ $p['employee_code'] ?? 'N/A' }}</td>
                        <td>{{ $p['employee_name'] ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($p['payroll_month'])->setTimezone(config('app.timezone'))->format('F Y') }}</td>
                        <td>{{ !empty($p['generated_at']) ? \Carbon\Carbon::parse($p['generated_at'])->setTimezone(config('app.timezone'))->format('d M Y, h:i A') : 'N/A' }}</td>
                        <td>₹{{ number_format($p['gross_amount'] ?? 0, 2) }}</td>
                        <td>₹{{ number_format($p['deductions'] ?? 0, 2) }}</td>
                        <td>₹{{ number_format($p['net_amount'] ?? 0, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $p['status'] == 'PAID' ? 'success' : ($p['status'] == 'FINALIZED' ? 'primary' : 'secondary') }}">
                                {{ $p['status'] }}
                            </span>
                        </td>
                        <td>
                            <a href="#" 
                               class="btn btn-sm btn-dark viewPayroll"
                               data-name="{{ $p['employee_name'] }}"
                               data-code="{{ $p['employee_code'] }}"
                               data-month="{{ \Carbon\Carbon::parse($p['payroll_month'])->format('F Y') }}"
                               data-gross="{{ number_format($p['gross_amount'] ?? 0, 2) }}"
                               data-deductions="{{ number_format($p['deductions'] ?? 0, 2) }}"
                               data-net="{{ number_format($p['net_amount'] ?? 0, 2) }}"
                               data-status="{{ $p['status'] }}">
                               View
                            </a>
                            <a href="#" class="btn btn-sm btn-outline-secondary">Download</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Payroll Slip Modal -->
<div class="modal fade" id="payrollModal" tabindex="-1" aria-labelledby="payrollModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background:#1c1e24; color:#fff; border:none; border-radius:16px;">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold" id="payrollModalLabel">Payroll Slip</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="payrollDetails" class="p-3 text-muted">Loading details...</div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- JS Section -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Payroll "View" button popup
    const modal = new bootstrap.Modal(document.getElementById('payrollModal'));
    const modalBody = document.getElementById('payrollDetails');

    document.body.addEventListener('click', function(e) {
        if (e.target.classList.contains('viewPayroll')) {
            e.preventDefault();
            const btn = e.target;
            modalBody.innerHTML = `
                <div class="p-3">
                    <h5 class="fw-bold mb-3">${btn.dataset.name} 
                        <small class="text-muted">(${btn.dataset.code})</small>
                    </h5>
                    <ul class="list-group bg-transparent border-0">
                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                            <span>Payroll Month</span><span>${btn.dataset.month}</span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                            <span>Gross Amount</span><span>₹${btn.dataset.gross}</span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                            <span>Deductions</span><span>₹${btn.dataset.deductions}</span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                            <span>Net Pay</span><span class="fw-bold text-success">₹${btn.dataset.net}</span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                            <span>Status</span>
                            <span class="badge bg-${btn.dataset.status=='PAID'?'success':(btn.dataset.status=='FINALIZED'?'primary':'secondary')}">${btn.dataset.status}</span>
                        </li>
                    </ul>
                </div>
            `;
            modal.show();
        }
    });

    // Filter functionality (unchanged)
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
                    payrollTableBody.innerHTML =
                        `<tr><td colspan="9" class="text-center text-muted">No payroll data available.</td></tr>`;
                    payrollTitle.innerText = '(No data)';
                    return;
                }

                data.forEach(p => {
                    const payrollDate = new Date(p.payroll_month).toLocaleString('default', {
                        month: 'long', year: 'numeric'
                    });
                    const generatedDate = p.generated_at ? new Date(p.generated_at)
                        .toLocaleString('en-IN', {
                            day: '2-digit', month: 'short', year: 'numeric',
                            hour: '2-digit', minute: '2-digit', hour12: true
                        }) : 'N/A';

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
                                <a href="#" class="btn btn-sm btn-dark viewPayroll"
                                   data-name="${p.employee_name}"
                                   data-code="${p.employee_code}"
                                   data-month="${payrollDate}"
                                   data-gross="${Number(p.gross_amount || 0).toLocaleString('en-IN', {minimumFractionDigits:2})}"
                                   data-deductions="${Number(p.deductions || 0).toLocaleString('en-IN', {minimumFractionDigits:2})}"
                                   data-net="${Number(p.net_amount || 0).toLocaleString('en-IN', {minimumFractionDigits:2})}"
                                   data-status="${p.status}">
                                   View
                                </a>
                                <a href="#" class="btn btn-sm btn-outline-secondary">Download</a>
                            </td>
                        </tr>`;
                });

                const monthName = new Date(data[0].payroll_month).toLocaleString('default', { month: 'long' });
                payrollTitle.innerText = `(Showing data for ${monthName} ${year})`;
            })
            .catch(err => {
                console.error('Error fetching payrolls:', err);
                payrollTableBody.innerHTML =
                    `<tr><td colspan="9" class="text-center text-danger">Failed to load data.</td></tr>`;
            });
    }

    filterYear.addEventListener('change', fetchFilteredPayrolls);
    filterMonth.addEventListener('change', fetchFilteredPayrolls);

    // CSV Export (unchanged)
    document.getElementById('exportCsv').addEventListener('click', function() {
        let table = document.getElementById('payrollTable');
        let rows = Array.from(table.querySelectorAll('tr'));
        let csvContent = rows.map(row => Array.from(row.querySelectorAll('th, td')).map(cell =>
            `"${cell.innerText}"`).join(',')).join('\n');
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
</script>
@endsection
