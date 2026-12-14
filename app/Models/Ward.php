<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Ward extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'wards';
    protected $fillable = ['branch_id','name','type','floor','capacity','charges_per_day','is_active'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function branch(){ return $this->belongsTo(Branch::class); }
    public function beds(){ return $this->hasMany(Bed::class); }
}
