<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class ChartOfAccount extends Model
{
    use HasFactory;
    protected $table = 'chart_of_accounts';
    protected $fillable = ['code','name','type','parent_id','balance','is_active','description'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function parent(){ return $this->belongsTo(ChartOfAccount::class,'parent_id'); }
    public function children(){ return $this->hasMany(ChartOfAccount::class,'parent_id'); }
}
