<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class InventoryItem extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'inventory_items';
    protected $fillable = ['name','category','sku','unit','quantity','reorder_level','purchase_price','selling_price','warehouse','supplier_id','is_active'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function supplier(){ return $this->belongsTo(Supplier::class); }
    public function getSupplierNameAttribute(){ return $this->supplier?->name; }
}
