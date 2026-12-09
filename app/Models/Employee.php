<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Employee extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'employees';
    protected $fillable = ['branch_id','department_id','user_id','employee_id','name','email','phone','designation','salary','joining_date','status'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function branch(){ return $this->belongsTo(Branch::class); }
    public function department(){ return $this->belongsTo(Department::class); }
    public function getDepartmentNameAttribute(){ return $this->department?->name; }
}
