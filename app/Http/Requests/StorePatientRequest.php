<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StorePatientRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }
    public function rules(): array { return ['name'=>'required|string|max:255','phone'=>'required|string|max:20','gender'=>'required|in:Male,Female,Other','date_of_birth'=>'nullable|date','blood_group'=>'nullable|string|max:5','email'=>'nullable|email|max:255','address'=>'nullable|string','nid_passport'=>'nullable|string|max:50','emergency_contact'=>'nullable|string|max:20','department_id'=>'nullable|exists:departments,id']; }
}
