<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class PharmacySale extends Model
{
    use HasFactory;
    protected $table = 'pharmacy_sales';
    protected $fillable = ['patient_id','invoice_number','total_amount','paid_amount','payment_method','status','sold_by'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function patient(){ return $this->belongsTo(Patient::class); }
    public function getPatientNameAttribute(){ return $this->patient?->name; }
}
