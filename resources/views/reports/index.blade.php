@extends('layouts.app', ['title' => 'Reports'])
@section('content')<h3 class="mb-3">Reports</h3><div class="card p-4"><div class="row g-2">
@foreach(\App\Support\Menu::all()[11]['children'] as $c)<div class="col-md-4"><a class="btn btn-outline-primary w-100" href="{{ Route::has($c['route']) ? route($c['route']) : url($c['uri']) }}">{{ $c['label'] }}</a></div>@endforeach
</div></div>@endsection
