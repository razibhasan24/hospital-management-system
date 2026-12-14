<?php
namespace App\Http\Controllers;
class InvoiceController extends CrudController
{
    protected string $model = \App\Models\Invoice::class;
    protected string $title = 'Invoices';
    protected string $route = 'billing';
    protected array $columns = [
        'invoice_number' => 'Invoice #',
        'patient_name' => 'Patient',
        'type' => 'Type',
        'total_amount' => 'Total (BDT)',
        'paid_amount' => 'Paid',
        'due_amount' => 'Due',
        'status' => 'Status',
    ];
    protected array $searchFields = ["invoice_number", "type", "status"];
    protected array $rules = [
        'patient_id' => 'required|exists:patients,id',
        'type' => 'required|string|max:50',
        'subtotal' => 'required|numeric|min:0',
        'discount' => 'nullable|numeric|min:0',
        'tax' => 'nullable|numeric|min:0',
        'total_amount' => 'required|numeric|min:0',
        'paid_amount' => 'nullable|numeric|min:0',
        'payment_method' => 'nullable|string|max:50',
        'notes' => 'nullable|string',
    ];
    protected array $fields = [
        ['name'=>'patient_id','label'=>'Patient ID','type'=>'number'],
        ['name'=>'type','label'=>'Billing Type','type'=>'select'],
        ['name'=>'subtotal','label'=>'Subtotal (BDT)','type'=>'number'],
        ['name'=>'discount','label'=>'Discount (BDT)','type'=>'number'],
        ['name'=>'tax','label'=>'Tax / VAT (BDT)','type'=>'number'],
        ['name'=>'total_amount','label'=>'Total Amount (BDT)','type'=>'number'],
        ['name'=>'paid_amount','label'=>'Paid Amount (BDT)','type'=>'number'],
        ['name'=>'payment_method','label'=>'Payment Method','type'=>'select'],
        ['name'=>'notes','label'=>'Notes','type'=>'textarea'],
    ];
    protected array $with = ["patient"];

    protected function beforeStore(array $data, \Illuminate\Http\Request $request)
    {
        $data['invoice_number'] = 'INV-'.date('Ymd').'-'.str_pad((string)(\App\Models\Invoice::count() + 1), 4, '0', STR_PAD_LEFT);
        $data['invoice_date'] = now()->toDateString();
        $data['branch_id'] = \App\Models\Branch::query()->value('id');
        $data['due_amount'] = (float)($data['total_amount'] ?? 0) - (float)($data['paid_amount'] ?? 0);
        $data['status'] = $data['due_amount'] <= 0 ? 'Paid' : ((float)($data['paid_amount'] ?? 0) > 0 ? 'Partial' : 'Unpaid');
        $inv = \App\Models\Invoice::create($data);
        try { app(\App\Services\BillingService::class)->postServiceBilling($inv, (float)($data['paid_amount'] ?? 0)); } catch (\Throwable $e) { /* accounting posts when CoA is seeded */ }
        return $inv;
    }

    protected function formOptions(): array
    {
        $opts = [];
        if (in_array('gender', array_column($this->fields, 'name'))) $opts['gender'] = ['Male','Female','Other'];
        if (in_array('blood_group', array_column($this->fields, 'name'))) $opts['blood_group'] = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
        if (in_array('type', array_column($this->fields, 'name'))) {
            $opts['type'] = $this->route === 'wards' ? ['General Ward','Cabin','VIP Cabin','ICU','CCU','HDU','NICU'] : ($this->route === 'billing' ? ['OPD','IPD','Emergency','Service','Pharmacy','Laboratory','Radiology','Surgery'] : ['General']);
        }
        if (in_array('category', array_column($this->fields, 'name'))) {
            $opts['category'] = $this->route === 'pharmacy' ? ['Tablet','Capsule','Syrup','Injection','Ointment','Drops'] : ($this->route === 'labs' ? ['Hematology','Biochemistry','Microbiology','Urine Tests','Hormone Tests','Blood Tests'] : ['General']);
        }
        if (in_array('unit', array_column($this->fields, 'name'))) $opts['unit'] = ['pcs','box','bottle','strip','vial'];
        if (in_array('payment_method', array_column($this->fields, 'name'))) $opts['payment_method'] = ['Cash','Bank','Card','bKash','Nagad','Rocket'];
        return $opts;
    }
}
