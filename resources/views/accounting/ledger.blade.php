@extends('layouts.app', ['title' => 'General Ledger'])
@section('content')<h3 class="mb-3">General Ledger</h3><div class="card p-3"><table class="table"><thead><tr><th>Date</th><th>Account</th><th>Reference</th><th>Debit</th><th>Credit</th></tr></thead><tbody>
@foreach($lines as $l)<tr><td>{{ $l->journalEntry?->entry_date }}</td><td>{{ $l->account?->name }}</td><td>{{ $l->journalEntry?->reference }}</td><td>{{ number_format($l->debit,2) }}</td><td>{{ number_format($l->credit,2) }}</td></tr>@endforeach</tbody></table>{{ $lines->links() }}</div>@endsection
