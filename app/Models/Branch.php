<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Branch extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'branches';
    protected $fillable = ['name','code','address','phone','email','is_active'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function users(){ return $this->hasMany(User::class); }
    public function departments(){ return $this->hasMany(Department::class); }
    public function patients(){ return $this->hasMany(Patient::class); }
}
