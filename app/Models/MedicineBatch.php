<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class MedicineBatch extends Model
{
    use HasFactory;
    protected $table = 'medicine_batches';
    protected $fillable = ['medicine_id','batch_number','quantity','purchase_price','selling_price','expiry_date','supplier_id'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function medicine(){ return $this->belongsTo(Medicine::class); }
}
