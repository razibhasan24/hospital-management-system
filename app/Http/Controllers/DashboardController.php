<?php
namespace App\Http\Controllers;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Admission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $totalPatients = Patient::count();
        $todaysAppointments = Appointment::whereDate('appointment_date', $today)->count();
        $activeDoctors = Doctor::where('is_active', true)->count();
        $totalBeds = Bed::count();
        $availableBeds = Bed::where('status', 'Available')->count();
        $occupiedBeds = Bed::where('status', 'Occupied')->count();
        $bedOccupancy = $totalBeds ? round($occupiedBeds / $totalBeds * 100) : 0;
        $totalAdmissions = Admission::where('status', 'Admitted')->count();
        $emergencyPatients = Patient::where('status', 'Emergency')->count();
        $todaysCollection = (float) Invoice::whereDate('invoice_date', $today)->sum('paid_amount');
        $outstandingDues = (float) Invoice::sum('due_amount');
        $byDepartment = Department::withCount('patients')->orderByDesc('patients_count')->take(5)->get();
        $trend = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $trend[] = ['label' => $d->format('D'), 'count' => Patient::whereDate('created_at', $d->toDateString())->count()];
        }
        $statusCounts = Appointment::whereDate('appointment_date', $today)
            ->select('status', DB::raw('count(*) as c'))->groupBy('status')->pluck('c', 'status');
        $appointmentsToday = Appointment::with(['patient','doctor','department'])->whereDate('appointment_date', $today)->orderBy('appointment_time')->take(10)->get();
        $recentAdmissions = Admission::with(['patient','bed'])->latest()->take(5)->get();
        $recentPayments = Invoice::with('patient')->latest()->take(5)->get();
        $lowStock = \App\Models\Medicine::whereColumn('stock_quantity','<=','reorder_level')->take(5)->get();
        return view('dashboard', compact('totalPatients','todaysAppointments','activeDoctors','totalBeds','availableBeds','occupiedBeds','bedOccupancy','totalAdmissions','emergencyPatients','todaysCollection','outstandingDues','byDepartment','trend','statusCounts','appointmentsToday','recentAdmissions','recentPayments','lowStock'));
    }

    public function variant(string $type)
    {
        // Operational / Financial / Department / Doctor / Pharmacy / Laboratory dashboards reuse the main dashboard data.
        return $this->index();
    }

    public function search(Request $request)
    {
        $q = $request->input('q', '');
        $patients = Patient::where('name','like',"%{$q}%")->orWhere('phone','like',"%{$q}%")->orWhere('patient_id','like',"%{$q}%")->take(10)->get();
        $doctors = \App\Models\Doctor::where('name','like',"%{$q}%")->take(10)->get();
        $appointments = Appointment::with(['patient','doctor'])->where('token','like',"%{$q}%")->take(10)->get();
        return view('search', compact('q','patients','doctors','appointments'));
    }
}
