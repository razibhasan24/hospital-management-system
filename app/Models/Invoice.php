<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Invoice extends Model
{
    use HasFactory;
    protected $table = 'invoices';
    protected $fillable = ['branch_id','patient_id','invoice_number','type','subtotal','discount','tax','total_amount','paid_amount','due_amount','status','payment_method','notes','invoice_date'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function patient(){ return $this->belongsTo(Patient::class); }
    public function items(){ return $this->hasMany(InvoiceItem::class); }
    public function payments(){ return $this->hasMany(Payment::class); }
    public function getPatientNameAttribute(){ return $this->patient?->name; }
}
