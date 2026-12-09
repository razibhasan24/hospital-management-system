<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class AccountingVoucher extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'accounting_vouchers';
    protected $fillable = ['branch_id','voucher_number','type','voucher_date','reference','narration','total_debit','total_credit','status','created_by','approved_by'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function entries(){ return $this->hasMany(AccountingVoucherEntry::class,'voucher_id'); }
    public function getTotalAttribute(){ return $this->total_debit; }
}
