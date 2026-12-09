<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class LabTest extends Model
{
    use HasFactory;
    protected $table = 'lab_tests';
    protected $fillable = ['category','name','code','price','unit','reference_range','is_active'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function requests(){ return $this->hasMany(LabRequest::class); }
}
