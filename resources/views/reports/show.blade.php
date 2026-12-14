@extends('layouts.app', ['title' => $title])
@section('content')<h3 class="mb-3">{{ $title }}</h3>
<div class="card p-3">
@if(is_array($data) && isset($data['rows']))<p>Total Debits: <strong>Tk. {{ number_format($data['total_debit'],2) }}</strong> · Total Credits: <strong>Tk. {{ number_format($data['total_credit'],2) }}</strong> · Balanced: <strong>{{ $data['balanced']?'Yes':'No' }}</strong></p>
<table class="table"><thead><tr><th>Account ID</th><th>Debit</th><th>Credit</th></tr></thead><tbody>@foreach($data['rows'] as $r)<tr><td>{{ $r->account_id }}</td><td>{{ number_format($r->debit,2) }}</td><td>{{ number_format($r->credit,2) }}</td></tr>@endforeach</tbody></table>
@else<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Details</th><th>Created</th></tr></thead><tbody>@forelse($data as $r)<tr><td>{{ $r->id }}</td><td>{{ $r->name ?? $r->invoice_number ?? $r->token ?? $r->bed_number ?? '-' }}</td><td>{{ $r->created_at }}</td></tr>@empty<tr><td colspan="3" class="text-muted">No records.</td></tr>@endforelse</tbody></table></div>{{ $data->links() }}@endif
</div>@endsection
