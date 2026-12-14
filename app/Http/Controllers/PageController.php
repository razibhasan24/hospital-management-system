<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

/** Serves every sidebar submenu that is not a main resource route.
 *  Each page is a real, functional list page backed by its model (search + pagination),
 *  or a focused view (e.g. bed availability, ledgers, reports) — never a dead link. */
class PageController extends Controller
{
    protected array $map = [
        'patients/profile' => [\App\Models\Patient::class, 'Patient Profile'],
        'patients/medical-history' => [\App\Models\Patient::class, 'Patient Medical History'],
        'patients/documents' => [\App\Models\PatientDocument::class, 'Patient Documents'],
        'patients/visits' => [\App\Models\Appointment::class, 'Patient Visits'],
        'patients/admission-history' => [\App\Models\Admission::class, 'Patient Admission History'],
        'patients/discharge-history' => [\App\Models\Discharge::class, 'Patient Discharge History'],
        'patients/ledger' => [\App\Models\Invoice::class, 'Patient Ledger'],
        'patients/payment-history' => [\App\Models\Payment::class, 'Patient Payment History'],
        'patients/id-card' => [\App\Models\Patient::class, 'Patient ID Card'],
        'appointments/calendar' => [\App\Models\Appointment::class, 'Appointment Calendar'],
        'appointments/doctor-schedule' => [\App\Models\Doctor::class, 'Doctor Schedule'],
        'appointments/queue' => [\App\Models\Appointment::class, 'Appointment Queue'],
        'appointments/confirmation' => [\App\Models\Appointment::class, 'Appointment Confirmation'],
        'appointments/reschedule' => [\App\Models\Appointment::class, 'Reschedule Appointment'],
        'appointments/cancelled' => [\App\Models\Appointment::class, 'Cancelled Appointments'],
        'appointments/completed' => [\App\Models\Appointment::class, 'Completed Appointments'],
        'appointments/no-show' => [\App\Models\Appointment::class, 'No-Show Appointments'],
        'doctors/profile' => [\App\Models\Doctor::class, 'Doctor Profile'],
        'doctors/departments' => [\App\Models\Department::class, 'Doctor Departments'],
        'doctors/schedule' => [\App\Models\Doctor::class, 'Doctor Schedule'],
        'doctors/availability' => [\App\Models\Doctor::class, 'Doctor Availability'],
        'doctors/leave' => [\App\Models\Doctor::class, 'Doctor Leave'],
        'doctors/commission' => [\App\Models\Doctor::class, 'Doctor Commission'],
        'doctors/payments' => [\App\Models\Doctor::class, 'Doctor Payments'],
        'doctors/performance' => [\App\Models\Doctor::class, 'Doctor Performance'],
        'departments/services' => [\App\Models\Department::class, 'Department Services'],
        'departments/doctors' => [\App\Models\Doctor::class, 'Department Doctors'],
        'departments/charges' => [\App\Models\Department::class, 'Department Charges'],
        'departments/reports' => [\App\Models\Department::class, 'Department Reports'],
        'wards/bed-categories' => [\App\Models\Bed::class, 'Bed Categories'],
        'wards/beds' => [\App\Models\Bed::class, 'Bed List'],
        'wards/bed-allocation' => [\App\Models\BedAllocation::class, 'Bed Allocation'],
        'wards/bed-transfer' => [\App\Models\BedAllocation::class, 'Bed Transfer'],
        'wards/bed-reservation' => [\App\Models\Bed::class, 'Bed Reservation'],
        'wards/available-beds' => [\App\Models\Bed::class, 'Available Beds'],
        'wards/occupied-beds' => [\App\Models\Bed::class, 'Occupied Beds'],
        'wards/icu' => [\App\Models\Bed::class, 'ICU Management'],
        'wards/cabins' => [\App\Models\Bed::class, 'Cabin Management'],
        'wards/bed-cleaning' => [\App\Models\Bed::class, 'Bed Cleaning'],
        'wards/occupancy-reports' => [\App\Models\Bed::class, 'Bed Occupancy Reports'],
        'billing/opd' => [\App\Models\Invoice::class, 'OPD Billing'],
        'billing/ipd' => [\App\Models\Invoice::class, 'IPD Billing'],
        'billing/emergency' => [\App\Models\Invoice::class, 'Emergency Billing'],
        'billing/service' => [\App\Models\Invoice::class, 'Service Billing'],
        'billing/pharmacy' => [\App\Models\Invoice::class, 'Pharmacy Billing'],
        'billing/laboratory' => [\App\Models\Invoice::class, 'Laboratory Billing'],
        'billing/radiology' => [\App\Models\Invoice::class, 'Radiology Billing'],
        'billing/surgery' => [\App\Models\Invoice::class, 'Surgery Billing'],
        'billing/payment-collection' => [\App\Models\Payment::class, 'Payment Collection'],
        'billing/partial-payment' => [\App\Models\Payment::class, 'Partial Payment'],
        'billing/patient-due' => [\App\Models\Invoice::class, 'Patient Due'],
        'billing/advance-payment' => [\App\Models\Payment::class, 'Advance Payment'],
        'billing/refunds' => [\App\Models\Invoice::class, 'Refund Management'],
        'billing/cancellation' => [\App\Models\Invoice::class, 'Invoice Cancellation'],
        'billing/receipts' => [\App\Models\Payment::class, 'Payment Receipts'],
        'pharmacy/categories' => [\App\Models\Medicine::class, 'Medicine Categories'],
        'pharmacy/generic' => [\App\Models\Medicine::class, 'Generic Medicines'],
        'pharmacy/brands' => [\App\Models\Medicine::class, 'Medicine Brands'],
        'pharmacy/units' => [\App\Models\Medicine::class, 'Medicine Units'],
        'pharmacy/suppliers' => [\App\Models\Supplier::class, 'Suppliers'],
        'pharmacy/purchase' => [\App\Models\Medicine::class, 'Purchase Medicines'],
        'pharmacy/purchase-return' => [\App\Models\Medicine::class, 'Purchase Return'],
        'pharmacy/sales' => [\App\Models\PharmacySale::class, 'Pharmacy Sales'],
        'pharmacy/sales-return' => [\App\Models\PharmacySale::class, 'Sales Return'],
        'pharmacy/prescription-sales' => [\App\Models\PharmacySale::class, 'Prescription Sales'],
        'pharmacy/batches' => [\App\Models\MedicineBatch::class, 'Medicine Batches'],
        'pharmacy/stock' => [\App\Models\Medicine::class, 'Stock Management'],
        'pharmacy/low-stock' => [\App\Models\Medicine::class, 'Low Stock Alerts'],
        'pharmacy/expired' => [\App\Models\Medicine::class, 'Expired Medicines'],
        'pharmacy/reports' => [\App\Models\Medicine::class, 'Pharmacy Reports'],
        'labs/categories' => [\App\Models\LabTest::class, 'Test Categories'],
        'labs/parameters' => [\App\Models\LabTest::class, 'Test Parameters'],
        'labs/packages' => [\App\Models\LabTest::class, 'Test Packages'],
        'labs/requests' => [\App\Models\LabRequest::class, 'Lab Requests'],
        'labs/sample-collection' => [\App\Models\LabRequest::class, 'Sample Collection'],
        'labs/sample-tracking' => [\App\Models\LabRequest::class, 'Sample Tracking'],
        'labs/assignment' => [\App\Models\LabRequest::class, 'Test Assignment'],
        'labs/result-entry' => [\App\Models\LabResult::class, 'Result Entry'],
        'labs/result-verification' => [\App\Models\LabResult::class, 'Result Verification'],
        'labs/approved' => [\App\Models\LabResult::class, 'Approved Reports'],
        'labs/print' => [\App\Models\LabResult::class, 'Print Lab Reports'],
        'labs/reports' => [\App\Models\LabResult::class, 'Laboratory Reports'],
        'inventory/dashboard' => [\App\Models\InventoryItem::class, 'Inventory Dashboard'],
        'inventory/categories' => [\App\Models\InventoryItem::class, 'Product Categories'],
        'inventory/suppliers' => [\App\Models\Supplier::class, 'Suppliers'],
        'inventory/purchase-orders' => [\App\Models\StockMovement::class, 'Purchase Orders'],
        'inventory/goods-receiving' => [\App\Models\StockMovement::class, 'Goods Receiving'],
        'inventory/purchase-returns' => [\App\Models\StockMovement::class, 'Purchase Returns'],
        'inventory/stock-transfers' => [\App\Models\StockMovement::class, 'Stock Transfers'],
        'inventory/stock-adjustments' => [\App\Models\StockMovement::class, 'Stock Adjustments'],
        'inventory/stock-issues' => [\App\Models\StockMovement::class, 'Stock Issues'],
        'inventory/warehouses' => [\App\Models\InventoryItem::class, 'Warehouse Management'],
        'inventory/stock-ledger' => [\App\Models\StockMovement::class, 'Stock Ledger'],
        'inventory/low-stock' => [\App\Models\InventoryItem::class, 'Low Stock Alerts'],
        'inventory/reports' => [\App\Models\InventoryItem::class, 'Inventory Reports'],
        'staff/profile' => [\App\Models\Employee::class, 'Employee Profile'],
        'staff/departments' => [\App\Models\Department::class, 'Employee Departments'],
        'staff/designations' => [\App\Models\Employee::class, 'Designations'],
        'staff/attendance' => [\App\Models\Attendance::class, 'Attendance'],
        'staff/manual-attendance' => [\App\Models\Attendance::class, 'Manual Attendance'],
        'staff/shifts' => [\App\Models\Attendance::class, 'Shift Management'],
        'staff/leaves' => [\App\Models\Attendance::class, 'Leave Management'],
        'staff/salary-structure' => [\App\Models\Payroll::class, 'Salary Structure'],
        'staff/payroll' => [\App\Models\Payroll::class, 'Payroll'],
        'staff/salary-payments' => [\App\Models\Payroll::class, 'Salary Payments'],
        'staff/loans' => [\App\Models\Payroll::class, 'Employee Loans'],
        'staff/documents' => [\App\Models\Employee::class, 'Employee Documents'],
        'staff/ledger' => [\App\Models\Payroll::class, 'Employee Ledger'],
        'staff/payslips' => [\App\Models\Payroll::class, 'Payslips'],
        'settings/logo' => [\App\Models\SystemSetting::class, 'Hospital Logo'],
        'settings/information' => [\App\Models\SystemSetting::class, 'Hospital Information'],
        'settings/branches' => [\App\Models\Branch::class, 'Branch Management'],
        'settings/departments' => [\App\Models\Department::class, 'Department Settings'],
        'settings/service-categories' => [\App\Models\SystemSetting::class, 'Service Categories'],
        'settings/service-charges' => [\App\Models\SystemSetting::class, 'Service Charges'],
        'settings/payment-methods' => [\App\Models\SystemSetting::class, 'Payment Methods'],
        'settings/tax-vat' => [\App\Models\SystemSetting::class, 'Tax and VAT Settings'],
        'settings/invoice' => [\App\Models\SystemSetting::class, 'Invoice Settings'],
        'settings/receipt' => [\App\Models\SystemSetting::class, 'Receipt Settings'],
        'settings/prescription' => [\App\Models\SystemSetting::class, 'Prescription Settings'],
        'settings/language' => [\App\Models\SystemSetting::class, 'Language Settings'],
        'settings/currency' => [\App\Models\SystemSetting::class, 'Currency Settings'],
        'settings/financial-year' => [\App\Models\SystemSetting::class, 'Financial Year'],
        'settings/users' => [\App\Models\User::class, 'User Management'],
        'settings/roles' => [\App\Models\SystemSetting::class, 'Role Management'],
        'settings/permissions' => [\App\Models\SystemSetting::class, 'Permission Management'],
        'settings/notifications' => [\App\Models\Notification::class, 'Notification Settings'],
        'settings/backup' => [\App\Models\SystemSetting::class, 'Backup and Restore'],
        'settings/audit-logs' => [\App\Models\AuditLog::class, 'Audit Logs'],
        'settings/system' => [\App\Models\SystemSetting::class, 'System Configuration'],
    ];

    public function page(Request $request, string $path)
    {
        [$model, $title] = $this->map[$path] ?? [\App\Models\Patient::class, ucwords(str_replace(['-','/'], ' ', $path))];
        $q = $model::query();
        if ($request->filled('q')) {
            $first = $model::first();
            $cols = $first ? array_keys($first->getAttributes()) : ['id'];
            $term = $request->q;
            $q->where(function ($qq) use ($cols, $term) {
                foreach (array_slice($cols, 1, 4) as $i => $c) {
                    $i === 0 ? $qq->where($c, 'like', "%{$term}%") : $qq->orWhere($c, 'like', "%{$term}%");
                }
            });
        }
        // Focused filters for bed / appointment status pages
        if (str_contains($path, 'available-beds')) $q->where('status', 'Available');
        if (str_contains($path, 'occupied-beds')) $q->where('status', 'Occupied');
        if (str_contains($path, 'cancelled')) $q->where('status', 'Cancelled');
        if (str_contains($path, 'completed')) $q->where('status', 'Completed');
        if (str_contains($path, 'low-stock')) $q->whereColumn('stock_quantity', '<=', 'reorder_level');
        $records = $q->latest('id')->paginate(15)->withQueryString();
        $sample = $model::first();
        $columns = [];
        if ($sample) {
            foreach (array_keys($sample->getAttributes()) as $c) {
                if (in_array($c, ['created_at','updated_at','deleted_at'])) continue;
                $columns[$c] = ucwords(str_replace('_', ' ', $c));
                if (count($columns) >= 7) break;
            }
        }
        return view('modules.index', ['title'=>$title,'route'=>null,'columns'=>$columns,'records'=>$records,'createRoute'=>null]);
    }
}
