<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class AccountingVoucherEntry extends Model
{
    use HasFactory;
    protected $table = 'accounting_voucher_entries';
    protected $fillable = ['voucher_id','account_id','debit','credit','narration'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function voucher(){ return $this->belongsTo(AccountingVoucher::class,'voucher_id'); }
    public function account(){ return $this->belongsTo(ChartOfAccount::class,'account_id'); }
    public function getAccountNameAttribute(){ return $this->account?->name; }
}
