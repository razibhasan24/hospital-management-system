<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Appointment extends Model
{
    use HasFactory;
    protected $table = 'appointments';
    protected $fillable = ['branch_id','patient_id','doctor_id','department_id','appointment_date','appointment_time','token','status','payment_status','consultation_fee','notes'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function patient(){ return $this->belongsTo(Patient::class); }
    public function doctor(){ return $this->belongsTo(Doctor::class); }
    public function department(){ return $this->belongsTo(Department::class); }
    public function getPatientNameAttribute(){ return $this->patient?->name; }
    public function getDoctorNameAttribute(){ return $this->doctor?->name; }
    public function getDepartmentNameAttribute(){ return $this->department?->name; }
}
