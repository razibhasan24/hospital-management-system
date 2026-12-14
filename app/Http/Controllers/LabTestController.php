<?php
namespace App\Http\Controllers;
class LabTestController extends CrudController
{
    protected string $model = \App\Models\LabTest::class;
    protected string $title = 'Lab Tests';
    protected string $route = 'labs';
    protected array $columns = [
        'name' => 'Test',
        'category' => 'Category',
        'code' => 'Code',
        'price' => 'Price (BDT)',
        'unit' => 'Unit',
    ];
    protected array $searchFields = ["name", "category", "code"];
    protected array $rules = [
        'name' => 'required|string|max:255',
        'category' => 'required|string|max:100',
        'code' => 'nullable|string|max:50',
        'price' => 'required|numeric|min:0',
        'unit' => 'nullable|string|max:20',
        'reference_range' => 'nullable|string',
    ];
    protected array $fields = [
        ['name'=>'name','label'=>'Test Name','type'=>'text'],
        ['name'=>'category','label'=>'Category','type'=>'select'],
        ['name'=>'code','label'=>'Test Code','type'=>'text'],
        ['name'=>'price','label'=>'Price (BDT)','type'=>'number'],
        ['name'=>'unit','label'=>'Unit','type'=>'text'],
        ['name'=>'reference_range','label'=>'Reference Range','type'=>'text'],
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
