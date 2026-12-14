<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Medicine extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'medicines';
    protected $fillable = ['name','generic_name','brand','category','unit','purchase_price','selling_price','stock_quantity','reorder_level','expiry_date','supplier_id','is_active'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function supplier(){ return $this->belongsTo(Supplier::class); }
    public function batches(){ return $this->hasMany(MedicineBatch::class); }
    public function getSupplierNameAttribute(){ return $this->supplier?->name; }
}
