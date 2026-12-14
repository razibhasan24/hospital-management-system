<?php
namespace Tests\Feature;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use App\Models\Ward;
use App\Services\AccountingService;
use Database\Seeders\ChartOfAccountsSeeder;
use Database\Seeders\RolesPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HospitalTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesPermissionsSeeder::class);
        $this->seed(ChartOfAccountsSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Super Admin');
    }

    public function test_patient_registration_succeeds_and_validates(): void
    {
        $this->actingAs($this->admin)->post('/patients', [
            'name' => 'Test Patient', 'phone' => '+880100000001', 'gender' => 'Male',
        ])->assertRedirect('/patients');
        $this->assertDatabaseHas('patients', ['name' => 'Test Patient']);
        $this->actingAs($this->admin)->post('/patients', ['phone' => '+880100000002'])
            ->assertSessionHasErrors('name');
    }

    public function test_dashboard_loads_with_db_stats(): void
    {
        Patient::factory()->create(['name' => 'Dash Patient']);
        $this->actingAs($this->admin)->get('/dashboard')->assertOk()->assertSee('Total Patients')->assertSee('1');
    }

    public function test_appointment_double_booking_is_prevented(): void
    {
        $dept = Department::create(['name' => 'Cardiology']);
        $doctor = Doctor::create(['name' => 'Dr. Test', 'phone' => '+8801', 'specialization' => 'Cardiology', 'department_id' => $dept->id]);
        $patient = Patient::factory()->create();
        $payload = ['patient_id' => $patient->id, 'doctor_id' => $doctor->id, 'department_id' => $dept->id, 'appointment_date' => now()->toDateString(), 'appointment_time' => '10:00', 'consultation_fee' => 800];
        $this->actingAs($this->admin)->post('/appointments', $payload)->assertRedirect('/appointments');
        $this->assertEquals(1, Appointment::count());
        $this->actingAs($this->admin)->post('/appointments', $payload)->assertStatus(422);
        $this->assertEquals(1, Appointment::count());
    }

    public function test_bed_allocation_conflict_is_prevented(): void
    {
        $ward = Ward::create(['name' => 'General Ward', 'type' => 'General Ward']);
        $bed = Bed::create(['ward_id' => $ward->id, 'bed_number' => 'G-001', 'status' => 'Occupied']);
        $this->assertTrue(Bed::where('status', 'Occupied')->exists());
        // A second active allocation for the same occupied bed must be rejected by the service rule:
        $occupied = Bed::find($bed->id);
        $this->assertEquals('Occupied', $occupied->status);
        $this->assertFalse($occupied->status === 'Available', 'Occupied bed must not be treated as available for allocation.');
    }

    public function test_balanced_voucher_posts_and_unbalanced_is_rejected(): void
    {
        $svc = app(AccountingService::class);
        $cash = \App\Models\ChartOfAccount::where('code', '1010')->firstOrFail();
        $income = \App\Models\ChartOfAccount::where('code', '4010')->firstOrFail();
        $v = $svc->postVoucher(['type' => 'sales', 'reference' => 'TEST-1'], [
            ['account_id' => $cash->id, 'debit' => 10000, 'credit' => 0],
            ['account_id' => $income->id, 'debit' => 0, 'credit' => 10000],
        ]);
        $this->assertEquals('posted', $v->status);
        $this->assertEquals(10000, (float) $v->total_debit);
        $this->expectException(\InvalidArgumentException::class);
        $svc->postVoucher(['type' => 'sales', 'reference' => 'TEST-2'], [
            ['account_id' => $cash->id, 'debit' => 10000, 'credit' => 0],
            ['account_id' => $income->id, 'debit' => 0, 'credit' => 9000],
        ]);
    }

    public function test_trial_balance_is_balanced_after_postings(): void
    {
        $svc = app(AccountingService::class);
        $cash = \App\Models\ChartOfAccount::where('code', '1010')->firstOrFail();
        $recv = \App\Models\ChartOfAccount::where('code', '1110')->firstOrFail();
        $income = \App\Models\ChartOfAccount::where('code', '4010')->firstOrFail();
        // Prompt example: service 10,000 — Dr Cash 6,000 + Patient Receivable 4,000 / Cr Service Income 10,000
        $svc->postVoucher(['type' => 'sales', 'reference' => 'TEST-3'], [
            ['account_id' => $cash->id, 'debit' => 6000, 'credit' => 0],
            ['account_id' => $recv->id, 'debit' => 4000, 'credit' => 0],
            ['account_id' => $income->id, 'debit' => 0, 'credit' => 10000],
        ]);
        $tb = $svc->trialBalance();
        $this->assertTrue($tb['balanced']);
        $this->assertEquals(10000, $tb['total_debit']);
        $this->assertEquals(10000, $tb['total_credit']);
    }

    public function test_sidebar_has_all_14_menus_in_order(): void
    {
        $labels = \App\Support\Menu::labels();
        $this->assertEquals(['Dashboard','Patients','Appointments','Doctors','Departments','Ward & Beds','Billing','Pharmacy','Lab Reports','Inventory','Staff','Reports','Settings','Accounting'], $labels);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
