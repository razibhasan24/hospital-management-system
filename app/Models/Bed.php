<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Bed extends Model
{
    use HasFactory;
    protected $table = 'beds';
    protected $fillable = ['branch_id','ward_id','bed_number','category','status','charges_per_day','patient_id'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function ward(){ return $this->belongsTo(Ward::class); }
    public function branch(){ return $this->belongsTo(Branch::class); }
    public function patient(){ return $this->belongsTo(Patient::class); }
    public function getWardNameAttribute(){ return $this->ward?->name; }
    public function getPatientNameAttribute(){ return $this->patient?->name; }
}
