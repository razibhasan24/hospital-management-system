<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Supplier extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'suppliers';
    protected $fillable = ['name','company','phone','email','address','is_active'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function medicines(){ return $this->hasMany(Medicine::class); }
}
