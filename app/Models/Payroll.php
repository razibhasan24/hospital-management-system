<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Payroll extends Model
{
    use HasFactory;
    protected $table = 'payrolls';
    protected $fillable = ['employee_id','month','year','basic_salary','allowances','deductions','overtime','net_salary','status','paid_at'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function employee(){ return $this->belongsTo(Employee::class); }
    public function getEmployeeNameAttribute(){ return $this->employee?->name; }
}
