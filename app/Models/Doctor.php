<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Doctor extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'doctors';
    protected $fillable = ['branch_id','department_id','user_id','name','email','phone','qualification','specialization','bmdc_registration','consultation_fee','commission_percent','is_active','available_from','available_to'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function branch(){ return $this->belongsTo(Branch::class); }
    public function department(){ return $this->belongsTo(Department::class); }
    public function user(){ return $this->belongsTo(User::class); }
    public function appointments(){ return $this->hasMany(Appointment::class); }
    public function getDepartmentNameAttribute(){ return $this->department?->name; }
}
