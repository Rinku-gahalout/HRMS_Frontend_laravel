@extends('frontend.layouts.app')

@section('content')

<style>
body {
    background: #0f172a;
    font-family: 'Inter', sans-serif;
}

/* Container */
.slip-container {
    max-width: 900px;
    margin: 40px auto;
}

/* Card */
.salary-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #e5e7eb;
    padding-bottom: 15px;
}

.company h2 {
    margin: 0;
    color: #4f46e5;
}

.company p {
    margin: 0;
    font-size: 13px;
    color: gray;
}

/* Employee Info */
.info {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    margin-top: 20px;
    gap: 10px;
}

.info div {
    font-size: 14px;
}

/* Table */
.table {
    width: 100%;
    margin-top: 25px;
    border-collapse: collapse;
}

.table th {
    text-align: left;
    background: #4f46e5;
    color: white;
    padding: 10px;
}

.table td {
    padding: 10px;
    border-bottom: 1px solid #eee;
}

/* Totals */
.total {
    margin-top: 20px;
    display: flex;
    justify-content: space-between;
}

.total div {
    font-size: 15px;
}

/* Net Salary Highlight */
.net {
    margin-top: 20px;
    padding: 15px;
    background: linear-gradient(135deg, #4f46e5, #06b6d4);
    color: white;
    border-radius: 10px;
    text-align: center;
    font-size: 18px;
    font-weight: bold;
}

/* Button */
.print-btn {
    margin-top: 20px;
    text-align: right;
}

.print-btn button {
    background: #4f46e5;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    cursor: pointer;
}

.print-btn button:hover {
    background: #3730a3;
}

/* Print */
@media print {
    body {
        background: white;
    }
    .print-btn {
        display: none;
    }
}
</style>

<div class="slip-container">

    <div class="salary-card">

        <!-- Header -->
        <div class="header">
            <div class="company">
                <h2>Your Company Pvt Ltd</h2>
                <p>Salary Slip - March 2026</p>
            </div>
            <div>
                <strong>EMP ID:</strong> EMP123
            </div>
        </div>

        <!-- Employee Info -->
        <div class="info">
            <div><strong>Name:</strong> John Doe</div>
            <div><strong>Designation:</strong> Software Engineer</div>
            <div><strong>Department:</strong> IT</div>
            <div><strong>Joining Date:</strong> 2023-01-15</div>
        </div>

        <!-- Salary Table -->
        <table class="table">
            <thead>
                <tr>
                    <th>Earnings</th>
                    <th>Amount</th>
                    <th>Deductions</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Basic Salary</td>
                    <td>₹30,000</td>
                    <td>PF</td>
                    <td>₹2,000</td>
                </tr>
                <tr>
                    <td>HRA</td>
                    <td>₹10,000</td>
                    <td>Tax</td>
                    <td>₹3,000</td>
                </tr>
                <tr>
                    <td>Bonus</td>
                    <td>₹5,000</td>
                    <td>Other</td>
                    <td>₹1,000</td>
                </tr>
            </tbody>
        </table>

        <!-- Totals -->
        <div class="total">
            <div><strong>Total Earnings:</strong> ₹45,000</div>
            <div><strong>Total Deductions:</strong> ₹6,000</div>
        </div>

        <!-- Net Salary -->
        <div class="net">
            Net Salary: ₹39,000
        </div>

        <!-- Print -->
        <div class="print-btn">
            <button onclick="window.print()">Print / Download</button>
        </div>

    </div>

</div>

@endsection