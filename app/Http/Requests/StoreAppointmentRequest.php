<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }
    public function rules(): array { return ['patient_id'=>'required|exists:patients,id','doctor_id'=>'required|exists:doctors,id','appointment_date'=>'required|date','appointment_time'=>'required','consultation_fee'=>'nullable|numeric|min:0']; }
}
