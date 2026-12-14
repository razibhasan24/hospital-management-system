<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class PatientDocument extends Model
{
    use HasFactory;
    protected $table = 'patient_documents';
    protected $fillable = ['patient_id','title','file_path','document_type'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function patient(){ return $this->belongsTo(Patient::class); }
}
