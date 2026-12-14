@extends('layouts.app', ['title' => 'New Voucher'])
@section('content')<h3 class="mb-3">New {{ ucfirst($type) }} Voucher</h3>
<div class="card p-4"><form method="POST" action="{{ route('accounting.vouchers.store') }}">@csrf
<input type="hidden" name="type" value="{{ $type }}">
<div class="row g-3 mb-3"><div class="col-md-4"><label class="form-label">Voucher Date</label><input type="date" name="voucher_date" value="{{ date('Y-m-d') }}" class="form-control" required></div><div class="col-md-8"><label class="form-label">Narration</label><input type="text" name="narration" class="form-control"></div></div>
<p class="fw-bold">Journal lines (at least 2; total debit must equal total credit)</p>
@for($i=0;$i<3;$i++)<div class="row g-2 mb-2"><div class="col-md-6"><select name="lines[{{ $i }}][account_id]" class="form-select"><option value="">— Account —</option>@foreach($accounts as $a)<option value="{{ $a->id }}">{{ $a->code }} — {{ $a->name }} ({{ $a->type }})</option>@endforeach</select></div><div class="col-md-3"><input type="number" step="0.01" name="lines[{{ $i }}][debit]" class="form-control" placeholder="Debit"></div><div class="col-md-3"><input type="number" step="0.01" name="lines[{{ $i }}][credit]" class="form-control" placeholder="Credit"></div></div>@endfor
<button class="btn btn-primary mt-2">Post Voucher</button></form>
<p class="text-muted small mt-3">Draft vouchers do not affect financial statements. Posted vouchers cannot be edited directly — use Reverse.</p></div>@endsection
