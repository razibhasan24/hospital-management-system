<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreDoctorRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }
    public function rules(): array { return ['name'=>'required|string|max:255','phone'=>'required|string|max:20','specialization'=>'required|string|max:255','consultation_fee'=>'nullable|numeric|min:0','department_id'=>'nullable|exists:departments,id']; }
}
