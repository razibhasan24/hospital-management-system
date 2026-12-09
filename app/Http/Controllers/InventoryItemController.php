<?php
namespace App\Http\Controllers;
class InventoryItemController extends CrudController
{
    protected string $model = \App\Models\InventoryItem::class;
    protected string $title = 'Inventory Items';
    protected string $route = 'inventory';
    protected array $columns = [
        'name' => 'Product',
        'category' => 'Category',
        'sku' => 'SKU',
        'quantity' => 'Qty',
        'purchase_price' => 'Cost (BDT)',
        'warehouse' => 'Warehouse',
    ];
    protected array $searchFields = ["name", "category", "sku"];
    protected array $rules = [
        'name' => 'required|string|max:255',
        'category' => 'nullable|string|max:100',
        'sku' => 'nullable|string|max:50',
        'unit' => 'nullable|string|max:20',
        'quantity' => 'nullable|integer|min:0',
        'reorder_level' => 'nullable|integer|min:0',
        'purchase_price' => 'nullable|numeric|min:0',
        'selling_price' => 'nullable|numeric|min:0',
        'warehouse' => 'nullable|string|max:100',
    ];
    protected array $fields = [
        ['name'=>'name','label'=>'Product Name','type'=>'text'],
        ['name'=>'category','label'=>'Category','type'=>'text'],
        ['name'=>'sku','label'=>'SKU','type'=>'text'],
        ['name'=>'unit','label'=>'Unit','type'=>'text'],
        ['name'=>'quantity','label'=>'Quantity','type'=>'number'],
        ['name'=>'reorder_level','label'=>'Reorder Level','type'=>'number'],
        ['name'=>'purchase_price','label'=>'Purchase Price (BDT)','type'=>'number'],
        ['name'=>'selling_price','label'=>'Selling Price (BDT)','type'=>'number'],
        ['name'=>'warehouse','label'=>'Warehouse','type'=>'text'],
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
