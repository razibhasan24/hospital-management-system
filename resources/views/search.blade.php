@extends('layouts.app', ['title' => 'Search Results'])
@section('content')
<h3>Search results for “{{ $q }}”</h3>
<div class="card p-3 mt-3"><h5>Patients ({{ $patients->count() }})</h5><ul>@forelse($patients as $p)<li><a href="{{ route('patients.show', $p->id) }}">{{ $p->name }}</a> — {{ $p->phone }} ({{ $p->patient_id }})</li>@empty<li class="text-muted">No patients found.</li>@endforelse</ul>
<h5 class="mt-3">Doctors ({{ $doctors->count() }})</h5><ul>@forelse($doctors as $d)<li>{{ $d->name }} — {{ $d->specialization }}</li>@empty<li class="text-muted">No doctors found.</li>@endforelse</ul>
<h5 class="mt-3">Appointments ({{ $appointments->count() }})</h5><ul>@forelse($appointments as $a)<li>{{ $a->token }} — {{ $a->patient?->name }} with {{ $a->doctor?->name }}</li>@empty<li class="text-muted">No appointments found.</li>@endforelse</ul></div>
@endsection
