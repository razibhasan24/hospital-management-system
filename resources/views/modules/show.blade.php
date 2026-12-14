@extends('layouts.app', ['title' => $title])
@section('content')
<h3 class="mb-3">{{ $title }}</h3>
<div class="card p-4"><dl class="row">@foreach($columns as $col=>$label)<dt class="col-sm-3">{{ $label }}</dt><dd class="col-sm-9">{{ $record->$col ?? '-' }}</dd>@endforeach</dl>
<a href="{{ route($route.'.index') }}" class="btn btn-outline-secondary">Back to List</a> <a href="{{ route($route.'.edit', $record->id) }}" class="btn btn-primary">Edit</a></div>
@endsection
