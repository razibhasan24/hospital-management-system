@extends('layouts.app', ['title' => $title])
@section('content')<h3 class="mb-3">{{ $title }}</h3>
<div class="card p-3"><p class="text-muted">Calculated from posted journal entries only. Draft vouchers are excluded.</p>
<p>Total Debits: <strong>Tk. {{ number_format($tb['total_debit'],2) }}</strong> · Total Credits: <strong>Tk. {{ number_format($tb['total_credit'],2) }}</strong> · Balanced: <strong>{{ $tb['balanced'] ? 'Yes' : 'No' }}</strong></p>
<table class="table"><thead><tr><th>Code</th><th>Account</th><th>Type</th></tr></thead><tbody>@foreach($accounts as $a)<tr><td>{{ $a->code }}</td><td>{{ $a->name }}</td><td>{{ $a->type }}</td></tr>@endforeach</tbody></table></div>@endsection
