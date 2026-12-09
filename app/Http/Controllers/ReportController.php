<?php
namespace App\Http\Controllers;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Invoice;
use App\Models\Patient;
use App\Services\AccountingService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index', ['title'=>'Reports']);
    }

    public function show(string $type, AccountingService $accounting)
    {
        $title = ucwords(str_replace('-', ' ', $type));
        $data = match($type) {
            'patients' => Patient::latest()->paginate(15),
            'appointments' => Appointment::with(['patient','doctor'])->latest()->paginate(15),
            'bed-occupancy' => Bed::with('ward')->paginate(15),
            'daily-collection' => Invoice::whereDate('invoice_date', now()->toDateString())->paginate(15),
            'monthly-collection' => Invoice::whereMonth('invoice_date', now()->month)->paginate(15),
            'outstanding-due' => Invoice::where('due_amount','>',0)->paginate(15),
            'income','expenses','profit-loss','balance-sheet','trial-balance','cash-flow' => $accounting->trialBalance(),
            default => Invoice::latest()->paginate(15),
        };
        return view('reports.show', compact('title','type','data'));
    }
}
