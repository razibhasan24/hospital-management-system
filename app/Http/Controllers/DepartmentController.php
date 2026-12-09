<?php
namespace App\Http\Controllers;
class DepartmentController extends CrudController
{
    protected string $model = \App\Models\Department::class;
    protected string $title = 'Departments';
    protected string $route = 'departments';
    protected array $columns = [
        'name' => 'Name',
        'code' => 'Code',
        'is_active' => 'Active',
    ];
    protected array $searchFields = ["name", "code"];
    protected array $rules = [
        'name' => 'required|string|max:255',
        'code' => 'nullable|string|max:20',
        'description' => 'nullable|string',
    ];
    protected array $fields = [
        ['name'=>'name','label'=>'Department Name','type'=>'text'],
        ['name'=>'code','label'=>'Code','type'=>'text'],
        ['name'=>'description','label'=>'Description','type'=>'textarea'],
    ];
    protected array $with = [];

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
