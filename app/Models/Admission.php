<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Admission extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'admissions';
    protected $fillable = ['branch_id','patient_id','doctor_id','department_id','ward_id','bed_id','admission_number','admission_date','discharge_date','diagnosis','status','attending_doctor','referring_doctor'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function patient(){ return $this->belongsTo(Patient::class); }
    public function doctor(){ return $this->belongsTo(Doctor::class); }
    public function department(){ return $this->belongsTo(Department::class); }
    public function ward(){ return $this->belongsTo(Ward::class); }
    public function bed(){ return $this->belongsTo(Bed::class); }
    public function getPatientNameAttribute(){ return $this->patient?->name; }
    public function getBedNumberAttribute(){ return $this->bed?->bed_number; }
}
