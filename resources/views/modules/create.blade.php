@extends('layouts.app', ['title' => $title])
@section('content')
<h3 class="mb-3">{{ $title }}</h3>
<div class="card p-4"><form method="POST" action="{{ $record ? route($route.'.update', $record->id) : route($route.'.store') }}">@csrf @if($record) @method('PUT') @endif
<div class="row g-3">
@foreach($fields as $f)
<div class="col-md-6"><label class="form-label">{{ $f['label'] }}</label>
@if($f['type']==='select')<select name="{{ $f['name'] }}" class="form-select">@foreach($options[$f['name']] ?? [] as $o)<option value="{{ $o }}" {{ old($f['name'], $record?->{$f['name']})==$o?'selected':'' }}>{{ $o }}</option>@endforeach</select>
@elseif($f['type']==='textarea')<textarea name="{{ $f['name'] }}" class="form-control" rows="3">{{ old($f['name'], $record?->{$f['name']}) }}</textarea>
@else<input type="{{ $f['type'] }}" name="{{ $f['name'] }}" value="{{ old($f['name'], $record?->{$f['name']}) }}" class="form-control" step="any">@endif</div>
@endforeach
</div>
<div class="mt-4"><button class="btn btn-primary" style="background:#7c3aed;border:none">Save</button> <a href="{{ route($route.'.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
</form></div>
@endsection
