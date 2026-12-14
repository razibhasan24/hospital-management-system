<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class BedAllocation extends Model
{
    use HasFactory;
    protected $table = 'bed_allocations';
    protected $fillable = ['bed_id','patient_id','admission_id','allocated_at','released_at','status'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function bed(){ return $this->belongsTo(Bed::class); }
    public function patient(){ return $this->belongsTo(Patient::class); }
    public function admission(){ return $this->belongsTo(Admission::class); }
}
