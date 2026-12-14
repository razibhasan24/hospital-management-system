@extends('layouts.app', ['title' => 'Accounting Dashboard'])
@section('content')
<h3 class="mb-3">Accounting Dashboard</h3>
<div class="row g-3 mb-3">
<div class="col-md-3"><div class="card p-3"><div class="text-muted">Total Debits (posted)</div><div class="fs-4 fw-bold">Tk. {{ number_format($totalDebit,2) }}</div></div></div>
<div class="col-md-3"><div class="card p-3"><div class="text-muted">Total Credits (posted)</div><div class="fs-4 fw-bold">Tk. {{ number_format($totalCredit,2) }}</div></div></div>
<div class="col-md-3"><div class="card p-3"><div class="text-muted">Books Balanced</div><div class="fs-4 fw-bold {{ $balanced?'text-success':'text-danger' }}">{{ $balanced?'Yes':'No — investigate' }}</div></div></div>
<div class="col-md-3"><div class="card p-3"><div class="text-muted">Accounts Receivable</div><div class="fs-4 fw-bold">Tk. {{ number_format($receivable,2) }}</div></div></div>
</div>
<div class="card p-3"><h5>Recent Vouchers</h5><table class="table"><thead><tr><th>Voucher #</th><th>Type</th><th>Date</th><th>Debit</th><th>Credit</th><th>Status</th></tr></thead><tbody>
@forelse($vouchers as $v)<tr><td>{{ $v->voucher_number }}</td><td>{{ $v->type }}</td><td>{{ $v->voucher_date }}</td><td>{{ number_format($v->total_debit,2) }}</td><td>{{ number_format($v->total_credit,2) }}</td><td><span class="badge bg-success">{{ $v->status }}</span></td></tr>@empty<tr><td colspan="6" class="text-muted">No vouchers yet.</td></tr>@endforelse</tbody></table>
<a href="{{ route('accounting.chart-of-accounts') }}" class="btn btn-outline-primary">Chart of Accounts</a> <a href="{{ route('accounting.trial-balance') }}" class="btn btn-outline-primary">Trial Balance</a> <a href="{{ route('accounting.journal-voucher') }}" class="btn btn-primary">New Journal Voucher</a></div>
@endsection
