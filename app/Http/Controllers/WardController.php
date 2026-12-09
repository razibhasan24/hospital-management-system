<?php
namespace App\Http\Controllers;
class WardController extends CrudController
{
    protected string $model = \App\Models\Ward::class;
    protected string $title = 'Wards';
    protected string $route = 'wards';
    protected array $columns = [
        'name' => 'Ward',
        'type' => 'Type',
        'floor' => 'Floor',
        'capacity' => 'Capacity',
        'charges_per_day' => 'Charges/Day',
    ];
    protected array $searchFields = ["name", "type"];
    protected array $rules = [
        'name' => 'required|string|max:255',
        'type' => 'required|string|max:100',
        'floor' => 'nullable|string|max:20',
        'capacity' => 'nullable|integer|min:1',
        'charges_per_day' => 'nullable|numeric|min:0',
    ];
    protected array $fields = [
        ['name'=>'name','label'=>'Ward Name','type'=>'text'],
        ['name'=>'type','label'=>'Ward Type','type'=>'select'],
        ['name'=>'floor','label'=>'Floor','type'=>'text'],
        ['name'=>'capacity','label'=>'Capacity (beds)','type'=>'number'],
        ['name'=>'charges_per_day','label'=>'Charges per Day (BDT)','type'=>'number'],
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
