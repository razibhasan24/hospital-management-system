<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Discharge extends Model
{
    use HasFactory;
    protected $table = 'discharges';
    protected $fillable = ['admission_id','patient_id','discharge_date','summary','approved_by','status'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function admission(){ return $this->belongsTo(Admission::class); }
    public function patient(){ return $this->belongsTo(Patient::class); }
}
