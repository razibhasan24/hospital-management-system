<?php
namespace App\Http\Controllers;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends CrudController
{
    protected string $model = \App\Models\Appointment::class;
    protected string $title = 'Appointments';
    protected string $route = 'appointments';
    protected array $columns = ['token'=>'Token','patient_name'=>'Patient','doctor_name'=>'Doctor','department_name'=>'Department','appointment_date'=>'Date','appointment_time'=>'Time','status'=>'Status'];
    protected array $searchFields = ['token','status'];
    protected array $rules = ['patient_id'=>'required|exists:patients,id','doctor_id'=>'required|exists:doctors,id','department_id'=>'nullable|exists:departments,id','appointment_date'=>'required|date','appointment_time'=>'required','status'=>'nullable|string|max:50','consultation_fee'=>'nullable|numeric|min:0','notes'=>'nullable|string'];
    protected array $fields = [
        ['name'=>'patient_id','label'=>'Patient ID','type'=>'number'],
        ['name'=>'doctor_id','label'=>'Doctor ID','type'=>'number'],
        ['name'=>'appointment_date','label'=>'Appointment Date','type'=>'date'],
        ['name'=>'appointment_time','label'=>'Appointment Time','type'=>'time'],
        ['name'=>'consultation_fee','label'=>'Consultation Fee (BDT)','type'=>'number'],
        ['name'=>'notes','label'=>'Notes','type'=>'textarea'],
    ];
    protected array $with = ['patient','doctor','department'];

    protected function beforeStore(array $data, Request $request)
    {
        $data['status'] = $data['status'] ?? 'Scheduled';
        // Prevent double booking: same doctor, same date, same time, not cancelled.
        $conflict = Appointment::where('doctor_id', $data['doctor_id'])
            ->where('appointment_date', $data['appointment_date'])
            ->where('appointment_time', $data['appointment_time'])
            ->where('status', '!=', 'Cancelled')->exists();
        if ($conflict) {
            abort(422, 'Doctor is already booked at this date and time. Please choose another slot.');
        }
        $data['token'] = 'APT-'.date('Ymd').'-'.str_pad((string)(Appointment::whereDate('appointment_date', $data['appointment_date'])->count() + 1), 3, '0', STR_PAD_LEFT);
        return Appointment::create($data);
    }
}
