<?php
namespace Database\Seeders;
use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\LabTest;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Supplier;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\Ward;
use App\Services\BillingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::firstOrCreate(['code'=>'CGH-01'], ['name'=>'City General Hospital','address'=>'Dhaka, Bangladesh','phone'=>'+880 2-XXXXXXX','email'=>'info@citygeneral.example']);
        $admin = User::firstOrCreate(['email'=>'admin@hospital.local'], ['name'=>'Hospital Admin','password'=>Hash::make('password'),'branch_id'=>$branch->id]);
        $admin->assignRole('Super Admin');

        $deptCounts = ['General Medicine'=>640,'Cardiology'=>420,'Orthopedics'=>360,'Pediatrics'=>280,'Gynecology'=>210,'Neurology'=>300,'Surgery'=>280,'Dermatology'=>220,'ENT'=>200,'Dental'=>180,'ICU'=>150,'Emergency'=>250,'Radiology'=>180,'Laboratory'=>172];
        $departments = [];
        foreach ($deptCounts as $name => $count) {
            $departments[$name] = Department::firstOrCreate(['name'=>$name,'branch_id'=>$branch->id], ['code'=>strtoupper(substr(preg_replace('/[^A-Z]/','',strtoupper($name)),0,4)),'is_active'=>true]);
        }
        // Doctors: 58 active (named ones first, matching the reference dashboard)
        $namedDoctors = [
            ['Dr. A. Verma','Cardiology','MBBS, MD (Cardiology)',1200,'BMDC-1001'],
            ['Dr. S. Khan','Gynecology','MBBS, MS (Gynae)',1000,'BMDC-1002'],
            ['Dr. R. Mehta','Orthopedics','MBBS, MS (Ortho)',900,'BMDC-1003'],
            ['Dr. P. Rao','Pediatrics','MBBS, MD (Pediatrics)',800,'BMDC-1004'],
        ];
        $doctors = [];
        foreach ($namedDoctors as [$name,$dept,$qual,$fee,$bmdc]) {
            $doctors[] = Doctor::firstOrCreate(['bmdc_registration'=>$bmdc], ['branch_id'=>$branch->id,'department_id'=>$departments[$dept]->id,'name'=>$name,'email'=>strtolower(str_replace(['Dr. ','. ',' '],['','','.'],$name)).'@hospital.local','phone'=>'+8801'.rand(300000000,999999999),'qualification'=>$qual,'specialization'=>$dept,'consultation_fee'=>$fee,'commission_percent'=>10,'is_active'=>true]);
        }
        $firstNames = ['Rahim','Karim','Fatima','Ayesha','Mohammad','Nusrat','Tanvir','Sadia','Hasan','Rina','Arif','Mitu','Shakib','Lamia','Imran','Farhana','Rasel','Nadia','Sohan','Priya'];
        $lastNames = ['Ahmed','Khan','Begum','Rahman','Hossain','Ali','Chowdhury','Islam','Uddin','Akter'];
        $specs = array_keys($deptCounts);
        for ($i = count($doctors); $i < 58; $i++) {
            $spec = $specs[$i % count($specs)];
            $doctors[] = Doctor::firstOrCreate(['bmdc_registration'=>'BMDC-'.(2000+$i)], ['branch_id'=>$branch->id,'department_id'=>$departments[$spec]->id,'name'=>'Dr. '.$firstNames[$i % 20].' '.$lastNames[$i % 10],'email'=>"doctor{$i}@hospital.local",'phone'=>'+8801'.rand(300000000,999999999),'qualification'=>'MBBS, MD','specialization'=>$spec,'consultation_fee'=>rand(500,1500),'commission_percent'=>10,'is_active'=>true]);
        }

        // Patients: 3,842 in bulk, distributed by department as in the reference image.
        if (Patient::count() < 3842) {
            $rows = []; $now = now();
            $named = [
                ['Rahul Sharma','Male','Cardiology'],['Priya Desai','Female','Gynecology'],
                ['Amit Patel','Male','Orthopedics'],['Neha Gupta','Female','Pediatrics'],
            ];
            $idx = 0;
            foreach ($named as [$nm,$g,$dept]) {
                $rows[] = $this->patientRow($branch->id, $departments[$dept]->id, 'PT-'.str_pad((string)++$idx,5,'0',STR_PAD_LEFT), $nm, $g, $now);
            }
            $total = 4;
            foreach ($deptCounts as $dept => $count) {
                $need = $count - ($dept==='Cardiology'?1:0) - ($dept==='Gynecology'?1:0) - ($dept==='Orthopedics'?1:0) - ($dept==='Pediatrics'?1:0);
                for ($j=0; $j<$need; $j++) {
                    $idx++; $total++;
                    $rows[] = $this->patientRow($branch->id, $departments[$dept]->id, 'PT-'.str_pad((string)$idx,5,'0',STR_PAD_LEFT), $firstNames[array_rand($firstNames)].' '.$lastNames[array_rand($lastNames)], $j%2?'Female':'Male', $now->copy()->subDays(rand(0,6)));
                    if (count($rows) >= 500) { DB::table('patients')->insert($rows); $rows=[]; }
                }
            }
            if ($rows) DB::table('patients')->insert($rows);
        }
        $patients = Patient::orderBy('id')->take(200)->get();
        $allPatients = Patient::orderBy('id')->get(['id','department_id']);

        // Wards & beds: 120 beds, 64 available (56 occupied)
        $wardTypes = [['General Ward','General',40],['Cabin','Cabin',30],['VIP Cabin','VIP Cabin',10],['ICU','ICU',20],['CCU','CCU',10],['Emergency','Emergency',10]];
        $beds = [];
        foreach ($wardTypes as [$wname,$cat,$cap]) {
            $ward = Ward::firstOrCreate(['name'=>$wname,'branch_id'=>$branch->id], ['type'=>$cat,'floor'=>'1','capacity'=>$cap,'charges_per_day'=> $cat==='ICU'?8000:($cat==='VIP Cabin'?5000:1500)]);
            for ($b=1; $b<=$cap; $b++) {
                $beds[] = Bed::firstOrCreate(['ward_id'=>$ward->id,'bed_number'=>$wname.'-'.str_pad((string)$b,3,'0',STR_PAD_LEFT)], ['branch_id'=>$branch->id,'category'=>$cat,'status'=>'Available','charges_per_day'=>$ward->charges_per_day]);
            }
        }
        // Occupy first 56 beds via admissions
        $occupied = array_slice($beds, 0, 56);
        foreach ($occupied as $i => $bed) {
            $patient = $allPatients[$i % count($allPatients)];
            $bed->update(['status'=>'Occupied','patient_id'=>$patient->id]);
            Admission::firstOrCreate(['admission_number'=>'ADM-'.str_pad((string)($i+1),5,'0',STR_PAD_LEFT)], [
                'branch_id'=>$branch->id,'patient_id'=>$patient->id,'doctor_id'=>$doctors[$i % count($doctors)]->id,
                'department_id'=>$patient->department_id,'ward_id'=>$bed->ward_id,'bed_id'=>$bed->id,
                'admission_date'=>now()->subDays(rand(0,5))->toDateString(),'diagnosis'=>'Under observation','status'=>'Admitted',
            ]);
        }

        // Appointments today: 126 (named 4 first, matching the reference dashboard)
        $today = now()->toDateString();
        if (Appointment::whereDate('appointment_date', $today)->count() < 126) {
            $namedAppts = [
                ['Rahul Sharma','Dr. A. Verma','Cardiology','10:00','Completed',1200],
                ['Priya Desai','Dr. S. Khan','Gynecology','10:30','In Progress',1000],
                ['Amit Patel','Dr. R. Mehta','Orthopedics','11:00','Scheduled',900],
                ['Neha Gupta','Dr. P. Rao','Pediatrics','11:30','Scheduled',800],
            ];
            $rows=[]; $n=0;
            foreach ($namedAppts as [$pn,$dn,$dept,$time,$status,$fee]) {
                $p = Patient::where('name',$pn)->first(); $d = Doctor::where('name',$dn)->first();
                $rows[] = ['branch_id'=>$branch->id,'patient_id'=>$p->id,'doctor_id'=>$d->id,'department_id'=>$departments[$dept]->id,'appointment_date'=>$today,'appointment_time'=>$time,'token'=>'APT-'.date('Ymd').'-'.str_pad((string)++$n,3,'0',STR_PAD_LEFT),'status'=>$status,'payment_status'=>$status==='Completed'?'Paid':'Unpaid','consultation_fee'=>$fee,'notes'=>null,'created_at'=>now(),'updated_at'=>now()];
            }
            $statuses = ['Completed'=>78,'Scheduled'=>32,'In Progress'=>10,'Cancelled'=>6];
            $statusList = [];
            foreach ($statuses as $s=>$c) for ($k=0;$k<$c;$k++) $statusList[]=$s;
            // first 4 already counted in the 78/32/10/6 split, so add remaining 122
            $remaining = array_slice($statusList, 4);
            foreach ($remaining as $status) {
                $p = $allPatients[rand(0, count($allPatients)-1)]; $d = $doctors[rand(0, count($doctors)-1)];
                $rows[] = ['branch_id'=>$branch->id,'patient_id'=>$p->id,'doctor_id'=>$d->id,'department_id'=>$p->department_id,'appointment_date'=>$today,'appointment_time'=>sprintf('%02d:%02d', rand(12,17), [0,15,30,45][rand(0,3)]),'token'=>'APT-'.date('Ymd').'-'.str_pad((string)++$n,3,'0',STR_PAD_LEFT),'status'=>$status,'payment_status'=>$status==='Completed'?'Paid':'Unpaid','consultation_fee'=>$d->consultation_fee,'notes'=>null,'created_at'=>now(),'updated_at'=>now()];
            }
            DB::table('appointments')->insert($rows);
        }

        // Lab tests, medicines, suppliers
        $supplier = Supplier::firstOrCreate(['name'=>'Square Pharmaceuticals Ltd.'], ['company'=>'Square Pharmaceuticals','phone'=>'+880 2-5500','email'=>'sales@square.example']);
        $meds = [['Napa 500mg','Paracetamol','Square','Tablet',0.80,1.00,500],['Amoxicillin 500mg','Amoxicillin','Beximco','Capsule',8.00,10.00,300],['Omeprazole 20mg','Omeprazole','Incepta','Capsule',5.00,7.00,8],['Ciprofloxacin 500mg','Ciprofloxacin','Renata','Tablet',6.00,8.50,120]];
        foreach ($meds as [$nm,$gen,$brand,$unit,$pp,$sp,$stock]) {
            Medicine::firstOrCreate(['name'=>$nm], ['generic_name'=>$gen,'brand'=>$brand,'category'=>$unit,'unit'=>'pcs','purchase_price'=>$pp,'selling_price'=>$sp,'stock_quantity'=>$stock,'reorder_level'=>10,'expiry_date'=>now()->addYear()->toDateString(),'supplier_id'=>$supplier->id]);
        }
        $tests = [['Hematology','Complete Blood Count (CBC)','CBC',800],['Biochemistry','Blood Sugar (Fasting)','FBS',400],['Biochemistry','Lipid Profile','LIPID',1500],['Microbiology','Urine Culture','UC',1200],['Hormone Tests','Thyroid Stimulating Hormone (TSH)','TSH',1000]];
        foreach ($tests as [$cat,$nm,$code,$price]) LabTest::firstOrCreate(['code'=>$code], ['category'=>$cat,'name'=>$nm,'price'=>$price,'unit'=>'mg/dL']);

        // Invoices + payments for today (so Today's Collection and Outstanding Dues are real)
        if (Invoice::count() === 0) {
            $billing = app(BillingService::class);
            foreach (range(1, 20) as $i) {
                $p = $allPatients[rand(0, count($allPatients)-1)];
                $total = rand(2000, 15000); $paid = $i % 3 === 0 ? $total : (int)($total * 0.6);
                $inv = Invoice::create(['branch_id'=>$branch->id,'patient_id'=>$p->id,'invoice_number'=>'INV-'.date('Ymd').'-'.str_pad((string)$i,4,'0',STR_PAD_LEFT),'type'=>['OPD','IPD','Laboratory','Pharmacy'][rand(0,3)],'subtotal'=>$total,'discount'=>0,'tax'=>0,'total_amount'=>$total,'paid_amount'=>$paid,'due_amount'=>$total-$paid,'status'=> $paid >= $total ? 'Paid' : 'Partial','payment_method'=>'Cash','invoice_date'=>$today]);
                Payment::create(['invoice_id'=>$inv->id,'patient_id'=>$p->id,'amount'=>$paid,'payment_method'=>'Cash','payment_date'=>$today,'received_by'=>'Cashier']);
                try { $billing->postServiceBilling($inv, (float)$paid); } catch (\Throwable $e) { /* accounting already seeded by other invoices */ }
            }
        }

        SystemSetting::firstOrCreate(['key'=>'hospital.name'], ['value'=>'City General Hospital','group_name'=>'hospital']);
        SystemSetting::firstOrCreate(['key'=>'hospital.currency'], ['value'=>'BDT','group_name'=>'hospital']);
        SystemSetting::firstOrCreate(['key'=>'hospital.timezone'], ['value'=>'Asia/Dhaka','group_name'=>'hospital']);
        SystemSetting::firstOrCreate(['key'=>'hospital.locale'], ['value'=>'en','group_name'=>'hospital']);
    }

    protected function patientRow(int $branchId, int $deptId, string $pid, string $name, string $gender, $created): array
    {
        return ['branch_id'=>$branchId,'department_id'=>$deptId,'patient_id'=>$pid,'name'=>$name,'gender'=>$gender,
            'date_of_birth'=>now()->subYears(rand(1,80))->toDateString(),'age'=>rand(1,80),
            'blood_group'=>['A+','B+','O+','AB+','A-'][rand(0,4)],'phone'=>'+8801'.rand(300000000,999999999),
            'email'=>null,'address'=>'Dhaka, Bangladesh','nid_passport'=>null,'emergency_contact'=>'+8801'.rand(300000000,999999999),
            'guardian_name'=>null,'medical_history'=>null,'allergies'=>null,'existing_diseases'=>null,'status'=>'Active',
            'created_at'=>$created,'updated_at'=>$created];
    }
}
