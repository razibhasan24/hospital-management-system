<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title ?? 'Dashboard' }} — {{ config('app.name') }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<style>
:root{--navy:#0a1931;--navy2:#12294d;--purple:#7c3aed;--cyan:#06b6d4}
body{background:#eef2f7;font-family:'Segoe UI',system-ui,sans-serif}
.sidebar{position:fixed;top:0;left:0;bottom:0;width:250px;background:linear-gradient(180deg,var(--navy),#0d2247);color:#fff;overflow-y:auto;z-index:1000}
.sidebar .brand{padding:20px 18px;font-weight:800;font-size:19px;border-bottom:1px solid rgba(255,255,255,.08)}
.sidebar .brand i{color:var(--cyan)}
.sidebar a.nav-link{color:#cbd5e1;border-radius:10px;margin:2px 10px;padding:9px 12px;display:flex;align-items:center;gap:10px}
.sidebar a.nav-link:hover{background:rgba(255,255,255,.08);color:#fff}
.sidebar a.nav-link.active{background:linear-gradient(90deg,#7c3aed,#a855f7);color:#fff;font-weight:600}
.sidebar .submenu a{padding-left:42px;font-size:13.5px}
.sidebar .submenu a.active{background:linear-gradient(90deg,#7c3aed,#a855f7);color:#fff}
.main{margin-left:250px;min-height:100vh;display:flex;flex-direction:column}
.topbar{background:#fff;box-shadow:0 1px 6px rgba(0,0,0,.08);padding:12px 24px;position:sticky;top:0;z-index:900;display:flex;align-items:center;gap:16px}
.topbar .search{flex:1;max-width:480px}
.content{padding:24px;flex:1}
.card{border:none;border-radius:16px;box-shadow:0 2px 10px rgba(10,25,49,.07)}
.stat-card .icon{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px}
@media(max-width:768px){.sidebar{width:220px;transform:translateX(-100%);transition:.3s}.sidebar.open{transform:none}.main{margin-left:0}}
</style>
</head>
<body>
<aside class="sidebar" id="sidebar">
  <div class="brand"><i class="fa-solid fa-heart-pulse me-2"></i>Hospital <span style="color:#22d3ee">ERP</span></div>
  @php $menus = \App\Support\Menu::all(); @endphp
  <nav class="py-2">
  @foreach($menus as $mi => $menu)
    @php $isActive = request()->is(ltrim(explode('/', $menu['children'][0]['uri'] ?? '')[0], '/').'*'); $collapseId = 'menu'.$mi; @endphp
    <a class="nav-link {{ $isActive ? 'active' : '' }}" data-bs-toggle="collapse" href="#{{ $collapseId }}" role="button" aria-expanded="{{ $isActive ? 'true' : 'false' }}">
      <i class="{{ $menu['icon'] }}"></i> {{ $menu['label'] }} <i class="fa-solid fa-chevron-down ms-auto" style="font-size:11px"></i>
    </a>
    <div class="collapse submenu {{ $isActive ? 'show' : '' }}" id="{{ $collapseId }}">
      @foreach($menu['children'] as $child)
        <a class="nav-link {{ Route::has($child['route']) && request()->routeIs($child['route']) ? 'active' : '' }}" href="{{ Route::has($child['route']) ? route($child['route']) : url($child['uri']) }}">{{ $child['label'] }}</a>
      @endforeach
    </div>
  @endforeach
  </nav>
</aside>
<div class="main">
  <header class="topbar">
    <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="fa-solid fa-bars"></i></button>
    <form class="search" action="{{ route('search') }}" method="GET"><div class="input-group"><span class="input-group-text bg-light border-0"><i class="fa-solid fa-magnifying-glass"></i></span><input name="q" value="{{ request('q') }}" class="form-control bg-light border-0" placeholder="Search patient, doctor, or appointment..."></div></form>
    <div class="ms-auto d-flex align-items-center gap-3">
      <a href="{{ route('settings.notifications') }}" class="text-dark position-relative"><i class="fa-solid fa-bell fs-5"></i><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ \App\Models\Notification::where('is_read', false)->count() }}</span></a>
      <div class="dropdown">
        <a class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle" href="#" data-bs-toggle="dropdown"><span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center me-2" style="width:36px;height:36px">{{ strtoupper(substr(auth()->user()->name ?? 'A',0,1)) }}</span> {{ auth()->user()->name ?? 'Admin' }}</a>
        <ul class="dropdown-menu dropdown-menu-end"><li><a class="dropdown-item" href="{{ route('settings.index') }}">Settings</a></li><li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item">Logout</button></form></li></ul>
      </div>
    </div>
  </header>
  <main class="content">
    <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li><li class="breadcrumb-item active">{{ $title ?? 'Dashboard' }}</li></ol></nav>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    @yield('content')
  </main>
  <footer class="text-center text-muted py-3 small">Hospital Management System &copy; {{ date('Y') }} — City General Hospital · Currency: BDT · Timezone: Asia/Dhaka</footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
