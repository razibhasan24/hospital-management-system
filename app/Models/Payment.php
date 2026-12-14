<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model
{
    use HasFactory;
    protected $table = 'payments';
    protected $fillable = ['invoice_id','patient_id','amount','payment_method','transaction_reference','payment_date','received_by','notes'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function invoice(){ return $this->belongsTo(Invoice::class); }
    public function patient(){ return $this->belongsTo(Patient::class); }
    public function getPatientNameAttribute(){ return $this->patient?->name; }
}
