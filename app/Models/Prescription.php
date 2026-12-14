<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Prescription extends Model
{
    use HasFactory;
    protected $table = 'prescriptions';
    protected $fillable = ['patient_id','doctor_id','appointment_id','diagnosis','notes','follow_up_date','status'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function patient(){ return $this->belongsTo(Patient::class); }
    public function doctor(){ return $this->belongsTo(Doctor::class); }
    public function getPatientNameAttribute(){ return $this->patient?->name; }
    public function getDoctorNameAttribute(){ return $this->doctor?->name; }
}
