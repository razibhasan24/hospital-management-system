<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Patient extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'patients';
    protected $fillable = ['branch_id','department_id','patient_id','name','gender','date_of_birth','age','blood_group','phone','email','address','nid_passport','emergency_contact','guardian_name','medical_history','allergies','existing_diseases','status'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function branch(){ return $this->belongsTo(Branch::class); }
    public function department(){ return $this->belongsTo(Department::class); }
    public function appointments(){ return $this->hasMany(Appointment::class); }
    public function admissions(){ return $this->hasMany(Admission::class); }
    public function invoices(){ return $this->hasMany(Invoice::class); }
    public function documents(){ return $this->hasMany(PatientDocument::class); }
    public function getDepartmentNameAttribute(){ return $this->department?->name; }
}
