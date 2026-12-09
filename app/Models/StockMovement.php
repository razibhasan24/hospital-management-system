<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class StockMovement extends Model
{
    use HasFactory;
    protected $table = 'stock_movements';
    protected $fillable = ['inventory_item_id','medicine_id','type','quantity','reference','notes','moved_by'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function inventoryItem(){ return $this->belongsTo(InventoryItem::class); }
    public function medicine(){ return $this->belongsTo(Medicine::class); }
}
