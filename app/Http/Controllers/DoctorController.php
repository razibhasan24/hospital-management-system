<?php
namespace App\Http\Controllers;
class DoctorController extends CrudController
{
    protected string $model = \App\Models\Doctor::class;
    protected string $title = 'Doctors';
    protected string $route = 'doctors';
    protected array $columns = [
        'name' => 'Name',
        'specialization' => 'Specialization',
        'department_name' => 'Department',
        'phone' => 'Phone',
        'consultation_fee' => 'Fee (BDT)',
        'is_active' => 'Active',
    ];
    protected array $searchFields = ["name", "specialization", "phone"];
    protected array $rules = [
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'required|string|max:20',
        'qualification' => 'nullable|string|max:255',
        'specialization' => 'required|string|max:255',
        'bmdc_registration' => 'nullable|string|max:100',
        'consultation_fee' => 'nullable|numeric|min:0',
        'commission_percent' => 'nullable|numeric|min:0|max:100',
        'department_id' => 'nullable|exists:departments,id',
    ];
    protected array $fields = [
        ['name'=>'name','label'=>'Full Name','type'=>'text'],
        ['name'=>'email','label'=>'Email','type'=>'email'],
        ['name'=>'phone','label'=>'Phone','type'=>'tel'],
        ['name'=>'qualification','label'=>'Qualification','type'=>'text'],
        ['name'=>'specialization','label'=>'Specialization','type'=>'text'],
        ['name'=>'bmdc_registration','label'=>'BMDC Registration No.','type'=>'text'],
        ['name'=>'consultation_fee','label'=>'Consultation Fee (BDT)','type'=>'number'],
        ['name'=>'commission_percent','label'=>'Commission %','type'=>'number'],
    ];
    protected array $with = ["department"];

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
