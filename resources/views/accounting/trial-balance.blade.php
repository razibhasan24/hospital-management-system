@extends('layouts.app', ['title' => 'Trial Balance'])
@section('content')<h3 class="mb-3">Trial Balance <span class="badge {{ $balanced?'bg-success':'bg-danger' }}">{{ $balanced?'Balanced':'Unbalanced' }}</span></h3>
<div class="card p-3"><table class="table"><thead><tr><th>Account</th><th>Debit (Tk.)</th><th>Credit (Tk.)</th></tr></thead><tbody>
@foreach($rows as $r)<tr><td>{{ $accounts[$r->account_id]->name ?? $r->account_id }} ({{ $accounts[$r->account_id]->code ?? '' }})</td><td>{{ number_format($r->debit,2) }}</td><td>{{ number_format($r->credit,2) }}</td></tr>@endforeach</tbody>
<tfoot><tr class="fw-bold"><td>Total</td><td>{{ number_format($totalDebit,2) }}</td><td>{{ number_format($totalCredit,2) }}</td></tr></tfoot></table></div>@endsection
