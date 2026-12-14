<?php
namespace App\Http\Controllers;
class PatientController extends CrudController
{
    protected string $model = \App\Models\Patient::class;
    protected string $title = 'Patients';
    protected string $route = 'patients';
    protected array $columns = [
        'patient_id' => 'Patient ID',
        'name' => 'Name',
        'phone' => 'Phone',
        'gender' => 'Gender',
        'blood_group' => 'Blood Group',
        'department_name' => 'Department',
        'status' => 'Status',
    ];
    protected array $searchFields = ["name", "phone", "patient_id", "nid_passport"];
    protected array $rules = [
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'gender' => 'required|in:Male,Female,Other',
        'date_of_birth' => 'nullable|date',
        'blood_group' => 'nullable|string|max:5',
        'email' => 'nullable|email|max:255',
        'address' => 'nullable|string',
        'nid_passport' => 'nullable|string|max:50',
        'emergency_contact' => 'nullable|string|max:20',
        'guardian_name' => 'nullable|string|max:255',
        'medical_history' => 'nullable|string',
        'allergies' => 'nullable|string',
        'department_id' => 'nullable|exists:departments,id',
    ];
    protected array $fields = [
        ['name'=>'name','label'=>'Full Name','type'=>'text'],
        ['name'=>'phone','label'=>'Phone','type'=>'tel'],
        ['name'=>'email','label'=>'Email','type'=>'email'],
        ['name'=>'gender','label'=>'Gender','type'=>'select'],
        ['name'=>'date_of_birth','label'=>'Date of Birth','type'=>'date'],
        ['name'=>'blood_group','label'=>'Blood Group','type'=>'select'],
        ['name'=>'nid_passport','label'=>'NID / Passport','type'=>'text'],
        ['name'=>'emergency_contact','label'=>'Emergency Contact','type'=>'tel'],
        ['name'=>'guardian_name','label'=>'Guardian Name','type'=>'text'],
        ['name'=>'address','label'=>'Address','type'=>'textarea'],
        ['name'=>'medical_history','label'=>'Medical History','type'=>'textarea'],
        ['name'=>'allergies','label'=>'Allergies','type'=>'textarea'],
    ];
    protected array $with = ["department"];

    protected function beforeStore(array $data, \Illuminate\Http\Request $request)
    {
        $data['patient_id'] = 'PT-'.str_pad((string)(\App\Models\Patient::count() + 1), 5, '0', STR_PAD_LEFT);
        $data['branch_id'] = \App\Models\Branch::query()->value('id');
        if (!empty($data['date_of_birth'])) $data['age'] = now()->diffInYears(\Carbon\Carbon::parse($data['date_of_birth']));
        return \App\Models\Patient::create($data);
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
