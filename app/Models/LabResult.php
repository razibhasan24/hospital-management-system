<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class LabResult extends Model
{
    use HasFactory;
    protected $table = 'lab_results';
    protected $fillable = ['lab_request_id','patient_id','parameter','result','unit','reference_range','status','verified_by'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function labRequest(){ return $this->belongsTo(LabRequest::class); }
    public function patient(){ return $this->belongsTo(Patient::class); }
}
