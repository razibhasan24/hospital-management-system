<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Attendance extends Model
{
    use HasFactory;
    protected $table = 'attendances';
    protected $fillable = ['employee_id','date','check_in','check_out','status','notes'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function employee(){ return $this->belongsTo(Employee::class); }
    public function getEmployeeNameAttribute(){ return $this->employee?->name; }
}
