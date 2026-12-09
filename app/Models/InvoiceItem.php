<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class InvoiceItem extends Model
{
    use HasFactory;
    protected $table = 'invoice_items';
    protected $fillable = ['invoice_id','description','category','quantity','unit_price','amount'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function invoice(){ return $this->belongsTo(Invoice::class); }
}
