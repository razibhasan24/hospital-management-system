<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Department extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'departments';
    protected $fillable = ['branch_id','name','code','description','head_doctor_id','is_active'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function branch(){ return $this->belongsTo(Branch::class); }
    public function doctors(){ return $this->hasMany(Doctor::class); }
    public function patients(){ return $this->hasMany(Patient::class); }
    public function headDoctor(){ return $this->belongsTo(Doctor::class,'head_doctor_id'); }
}
