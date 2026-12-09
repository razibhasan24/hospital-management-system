<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreVoucherRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }
    public function rules(): array { return ['type'=>'required|string','voucher_date'=>'required|date','lines'=>'required|array|min:2','lines.*.account_id'=>'required|exists:chart_of_accounts,id','lines.*.debit'=>'nullable|numeric|min:0','lines.*.credit'=>'nullable|numeric|min:0']; }
}
