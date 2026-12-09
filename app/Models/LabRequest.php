<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class LabRequest extends Model
{
    use HasFactory;
    protected $table = 'lab_requests';
    protected $fillable = ['patient_id','doctor_id','lab_test_id','status','requested_date','sample_collected_at'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function patient(){ return $this->belongsTo(Patient::class); }
    public function doctor(){ return $this->belongsTo(Doctor::class); }
    public function labTest(){ return $this->belongsTo(LabTest::class); }
    public function getPatientNameAttribute(){ return $this->patient?->name; }
    public function getTestNameAttribute(){ return $this->labTest?->name; }
}
