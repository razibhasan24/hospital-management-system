@extends('layouts.app', ['title' => 'Dashboard'])
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="fw-bold mb-0">Hospital Management <span class="text-info">Dashboard</span></h2><span class="badge bg-success fs-6">{{ now()->format('l, d F Y') }}</span></div>
<div class="row g-3 mb-3">
  @php $stats = [
    ['Total Patients', number_format($totalPatients), 'fa-users', '#eef2ff', '#4f46e5', '+12%'],
    ["Today's Appointments", $todaysAppointments, 'fa-calendar-check', '#fdf2f8', '#db2777', '+8%'],
    ['Active Doctors', $activeDoctors, 'fa-user-doctor', '#eff6ff', '#2563eb', ''],
    ['Available Beds', $availableBeds.' / '.$totalBeds, 'fa-bed', '#f5f3ff', '#7c3aed', ''],
    ['Total Admissions', $totalAdmissions, 'fa-hospital-user', '#f0fdf4', '#16a34a', ''],
    ['Emergency Patients', $emergencyPatients, 'fa-truck-medical', '#fff7ed', '#ea580c', ''],
    ["Today's Collection", 'Tk. '.number_format($todaysCollection, 2), 'fa-sack-dollar', '#ecfdf5', '#059669', ''],
    ['Outstanding Dues', 'Tk. '.number_format($outstandingDues, 2), 'fa-money-bill-wave', '#fef2f2', '#dc2626', ''],
  ]; @endphp
  @foreach($stats as [$label,$value,$icon,$bg,$color,$trend])
  <div class="col-md-3"><div class="card p-3 stat-card"><div class="d-flex align-items-center gap-3"><div class="icon" style="background:{{ $bg }};color:{{ $color }}"><i class="fa-solid {{ $icon }}"></i></div><div><div class="text-muted small">{{ $label }}</div><div class="fs-4 fw-bold">{{ $value }}</div>@if($trend)<span class="text-success small">↑ {{ $trend }}</span>@endif</div></div></div></div>
  @endforeach
</div>
<div class="row g-3 mb-3">
  <div class="col-md-4"><div class="card p-3"><h5>Bed Occupancy</h5><canvas id="bedChart" height="180"></canvas><p class="text-center mt-2"><span class="badge" style="background:#7c3aed">Occupied {{ $occupiedBeds }}</span> <span class="badge bg-info">Available {{ $availableBeds }}</span></p></div></div>
  <div class="col-md-8"><div class="card p-3"><h5>Patients by Department</h5><canvas id="deptChart" height="180"></canvas></div></div>
</div>
<div class="row g-3 mb-3">
  <div class="col-md-7"><div class="card p-3"><h5>Patient Trend (Last 7 Days)</h5><canvas id="trendChart" height="160"></canvas></div></div>
  <div class="col-md-5"><div class="card p-3"><h5>Appointment Status</h5><canvas id="apptChart" height="160"></canvas><p class="text-center fw-bold">{{ $todaysAppointments }} Today</p></div></div>
</div>
<div class="row g-3">
  <div class="col-md-8"><div class="card p-3"><div class="d-flex justify-content-between"><h5>Today's Appointments</h5><a href="{{ route('appointments.index') }}">View All →</a></div>
    <table class="table table-hover mt-2"><thead><tr><th>Patient</th><th>Doctor</th><th>Department</th><th>Time</th><th>Status</th></tr></thead><tbody>
    @forelse($appointmentsToday as $a)<tr><td>{{ $a->patient?->name }}</td><td>{{ $a->doctor?->name }}</td><td>{{ $a->department?->name }}</td><td>{{ \Carbon\Carbon::parse($a->appointment_time)->format('h:i A') }}</td><td><span class="badge {{ $a->status==='Completed'?'bg-success':($a->status==='In Progress'?'bg-primary':'bg-warning text-dark') }}">{{ $a->status }}</span></td></tr>@empty<tr><td colspan="5" class="text-muted">No appointments today.</td></tr>@endforelse
    </tbody></table></div></div>
  <div class="col-md-4"><div class="card p-3"><h5>Quick Actions</h5><div class="row g-2 mt-1">
    <div class="col-6"><a href="{{ route('patients.create') }}" class="btn btn-light w-100 py-3"><i class="fa-solid fa-user-plus d-block fs-4 text-primary"></i>Add Patient</a></div>
    <div class="col-6"><a href="{{ route('appointments.create') }}" class="btn btn-light w-100 py-3"><i class="fa-solid fa-calendar-plus d-block fs-4 text-info"></i>Book Appointment</a></div>
    <div class="col-6"><a href="{{ route('wards.beds') }}" class="btn btn-light w-100 py-3"><i class="fa-solid fa-bed d-block fs-4 text-success"></i>Manage Beds</a></div>
    <div class="col-6"><a href="{{ route('pharmacy.stock') }}" class="btn btn-light w-100 py-3"><i class="fa-solid fa-pills d-block fs-4 text-danger"></i>Pharmacy Stock</a></div>
    <div class="col-6"><a href="{{ route('billing.create') }}" class="btn btn-light w-100 py-3"><i class="fa-solid fa-receipt d-block fs-4 text-warning"></i>Create Invoice</a></div>
    <div class="col-6"><a href="{{ route('accounting.index') }}" class="btn btn-light w-100 py-3"><i class="fa-solid fa-scale-balanced d-block fs-4 text-secondary"></i>Accounting</a></div>
  </div>
  <h6 class="mt-3">Low Stock Medicines</h6><ul class="list-group list-group-flush">@forelse($lowStock as $m)<li class="list-group-item d-flex justify-content-between"><span>{{ $m->name }}</span><span class="badge bg-danger">{{ $m->stock_quantity }} left</span></li>@empty<li class="list-group-item text-muted">No low-stock medicines.</li>@endforelse</ul>
  </div></div>
</div>
@push('scripts')<script>
new Chart(document.getElementById('bedChart'),{type:'doughnut',data:{labels:['Occupied','Available'],datasets:[{data:[{{ $occupiedBeds }},{{ $availableBeds }}],backgroundColor:['#7c3aed','#38bdf8']}]},options:{cutout:'68%',plugins:{legend:{display:false}}}});
new Chart(document.getElementById('deptChart'),{type:'bar',data:{labels:{!! json_encode($byDepartment->pluck('name')) !!},datasets:[{data:{!! json_encode($byDepartment->pluck('patients_count')) !!},backgroundColor:['#7c3aed','#2563eb','#06b6d4','#f59e0b','#ec4899']}]},options:{indexAxis:'y',plugins:{legend:{display:false}}}});
new Chart(document.getElementById('trendChart'),{type:'line',data:{labels:{!! json_encode(collect($trend)->pluck('label')) !!},datasets:[{data:{!! json_encode(collect($trend)->pluck('count')) !!},borderColor:'#7c3aed',backgroundColor:'rgba(124,58,237,.15)',fill:true,tension:.4}]},options:{plugins:{legend:{display:false}}}});
new Chart(document.getElementById('apptChart'),{type:'doughnut',data:{labels:{!! json_encode($statusCounts->keys()) !!},datasets:[{data:{!! json_encode($statusCounts->values()) !!},backgroundColor:['#22c55e','#3b82f6','#f59e0b','#ec4899']}]},options:{cutout:'68%'}});
</script>@endpush
@endsection
