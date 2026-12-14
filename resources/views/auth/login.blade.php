<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login — Hospital Management System</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet"><style>body{background:linear-gradient(135deg,#0a1931,#1e3a8a);min-height:100vh;display:flex;align-items:center}.card{border-radius:20px}</style></head>
<body><div class="container"><div class="row justify-content-center"><div class="col-md-5"><div class="card shadow p-4">
<h3 class="text-center mb-1"><i class="fa-solid fa-heart-pulse text-primary"></i> Hospital ERP</h3>
<p class="text-center text-muted">Hospital Management System</p>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('login.post') }}">@csrf
<div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="admin@hospital.local" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" value="password" class="form-control" required></div>
<button class="btn btn-primary w-100" style="background:#7c3aed;border:none">Sign In</button></form>
<p class="text-muted small mt-3 text-center">Demo login: admin@hospital.local / password</p>
</div></div></div></div></body></html>
