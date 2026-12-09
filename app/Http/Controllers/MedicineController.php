<?php
namespace App\Http\Controllers;
class MedicineController extends CrudController
{
    protected string $model = \App\Models\Medicine::class;
    protected string $title = 'Medicines';
    protected string $route = 'pharmacy';
    protected array $columns = [
        'name' => 'Medicine',
        'generic_name' => 'Generic',
        'brand' => 'Brand',
        'category' => 'Category',
        'selling_price' => 'Price (BDT)',
        'stock_quantity' => 'Stock',
        'expiry_date' => 'Expiry',
    ];
    protected array $searchFields = ["name", "generic_name", "brand", "category"];
    protected array $rules = [
        'name' => 'required|string|max:255',
        'generic_name' => 'nullable|string|max:255',
        'brand' => 'nullable|string|max:255',
        'category' => 'nullable|string|max:100',
        'unit' => 'nullable|string|max:20',
        'purchase_price' => 'nullable|numeric|min:0',
        'selling_price' => 'required|numeric|min:0',
        'stock_quantity' => 'nullable|integer|min:0',
        'reorder_level' => 'nullable|integer|min:0',
        'expiry_date' => 'nullable|date',
    ];
    protected array $fields = [
        ['name'=>'name','label'=>'Medicine Name','type'=>'text'],
        ['name'=>'generic_name','label'=>'Generic Name','type'=>'text'],
        ['name'=>'brand','label'=>'Brand','type'=>'text'],
        ['name'=>'category','label'=>'Category','type'=>'select'],
        ['name'=>'unit','label'=>'Unit','type'=>'select'],
        ['name'=>'purchase_price','label'=>'Purchase Price (BDT)','type'=>'number'],
        ['name'=>'selling_price','label'=>'Selling Price (BDT)','type'=>'number'],
        ['name'=>'stock_quantity','label'=>'Stock Quantity','type'=>'number'],
        ['name'=>'reorder_level','label'=>'Reorder Level','type'=>'number'],
        ['name'=>'expiry_date','label'=>'Expiry Date','type'=>'date'],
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
