@extends('layouts.app', ['title' => $title])
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3>{{ $title }}</h3>
@if($createRoute && Route::has($createRoute))<a href="{{ route($createRoute) }}" class="btn btn-primary" style="background:#7c3aed;border:none"><i class="fa-solid fa-plus"></i> New</a>@endif</div>
<form method="GET" class="mb-3"><div class="input-group" style="max-width:420px"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search..."><button class="btn btn-outline-secondary">Search</button></div></form>
<div class="card p-3"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr>@foreach($columns as $label)<th>{{ $label }}</th>@endforeach<th>Actions</th></tr></thead><tbody>
@forelse($records as $r)<tr>@foreach(array_keys($columns) as $col)<td>{{ is_numeric($r->$col ?? null) && str_contains($col,'amount') ? 'Tk. '.number_format($r->$col,2) : ($r->$col ?? '-') }}</td>@endforeach
<td>@if($route)<a href="{{ route($route.'.show', $r->id) }}" class="btn btn-sm btn-outline-info">View</a> <a href="{{ route($route.'.edit', $r->id) }}" class="btn btn-sm btn-outline-primary">Edit</a> <form method="POST" action="{{ route($route.'.destroy', $r->id) }}" class="d-inline" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>@else<span class="text-muted">—</span>@endif</td></tr>
@empty<tr><td colspan="{{ count($columns)+1 }}" class="text-muted text-center py-4">No records found. @if($createRoute) Use “New” to add the first one. @endif</td></tr>@endforelse
</tbody></table></div>{{ $records->links() }}</div>
@endsection
