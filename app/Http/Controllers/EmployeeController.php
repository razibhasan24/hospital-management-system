<?php
namespace App\Http\Controllers;
class EmployeeController extends CrudController
{
    protected string $model = \App\Models\Employee::class;
    protected string $title = 'Employees';
    protected string $route = 'staff';
    protected array $columns = [
        'employee_id' => 'Employee ID',
        'name' => 'Name',
        'designation' => 'Designation',
        'department_name' => 'Department',
        'phone' => 'Phone',
        'salary' => 'Salary (BDT)',
        'status' => 'Status',
    ];
    protected array $searchFields = ["name", "designation", "employee_id"];
    protected array $rules = [
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'designation' => 'required|string|max:100',
        'salary' => 'nullable|numeric|min:0',
        'joining_date' => 'nullable|date',
        'department_id' => 'nullable|exists:departments,id',
    ];
    protected array $fields = [
        ['name'=>'name','label'=>'Full Name','type'=>'text'],
        ['name'=>'email','label'=>'Email','type'=>'email'],
        ['name'=>'phone','label'=>'Phone','type'=>'tel'],
        ['name'=>'designation','label'=>'Designation','type'=>'text'],
        ['name'=>'salary','label'=>'Monthly Salary (BDT)','type'=>'number'],
        ['name'=>'joining_date','label'=>'Joining Date','type'=>'date'],
    ];
    protected array $with = ["department"];

    protected function beforeStore(array $data, \Illuminate\Http\Request $request)
    {
        $data['employee_id'] = 'EMP-'.str_pad((string)(\App\Models\Employee::count() + 1), 4, '0', STR_PAD_LEFT);
        $data['branch_id'] = \App\Models\Branch::query()->value('id');
        return \App\Models\Employee::create($data);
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
