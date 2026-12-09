<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }
    public function rules(): array { return ['patient_id'=>'required|exists:patients,id','type'=>'required|string|max:50','total_amount'=>'required|numeric|min:0','subtotal'=>'required|numeric|min:0']; }
}
