<?php
namespace Database\Seeders;
use App\Models\ChartOfAccount;
use Illuminate\Database\Seeder;

class ChartOfAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['1000','Assets','Asset'], ['1010','Cash in Hand','Asset','1000'], ['1020','Bank Accounts','Asset','1000'],
            ['1110','Patient Receivables','Asset','1000'], ['1120','Pharmacy Inventory','Asset','1000'],
            ['1130','Insurance Receivables','Asset','1000'], ['1140','Medical Inventory','Asset','1000'],
            ['1150','Medical Equipment','Asset','1000'], ['1160','Furniture and Fixtures','Asset','1000'],
            ['2000','Liabilities','Liability'], ['1210','Supplier Payables','Liability','2000'],
            ['1220','Employee Payables','Liability','2000'], ['1310','Patient Advance Liability','Liability','2000'],
            ['1320','Tax Payable','Liability','2000'], ['2110','Doctor Payable','Liability','2000'], ['2120','Salary Payable','Liability','2000'],
            ['3000','Equity','Equity'], ['3010','Owner Capital','Equity','3000'], ['3020','Retained Earnings','Equity','3000'],
            ['4000','Income','Income'], ['4010','Consultation Income','Income','4000'], ['4020','Admission Income','Income','4000'],
            ['4030','Bed Charges Income','Income','4000'], ['4040','Laboratory Income','Income','4000'],
            ['4050','Radiology Income','Income','4000'], ['4060','Pharmacy Sales Income','Income','4000'],
            ['4070','Operation Theatre Income','Income','4000'], ['4080','Emergency Income','Income','4000'], ['4090','Other Hospital Income','Income','4000'],
            ['5000','Expenses','Expense'], ['5010','Doctor Salary','Expense','5000'], ['5015','Employee Salary','Expense','5000'],
            ['5020','Doctor Commission Expense','Expense','5000'], ['5030','Cost of Goods Sold','Expense','5000'],
            ['5040','Medicine Cost','Expense','5000'], ['5050','Utility Expenses','Expense','5000'],
            ['5060','Rent Expenses','Expense','5000'], ['5070','Maintenance Expenses','Expense','5000'],
            ['5080','Medical Supplies Expenses','Expense','5000'], ['5090','Administrative Expenses','Expense','5000'],
        ];
        $byCode = [];
        foreach ($accounts as $a) {
            $parent = isset($a[3]) ? ($byCode[$a[3]] ?? null) : null;
            $acc = ChartOfAccount::firstOrCreate(['code'=>$a[0]], ['name'=>$a[1],'type'=>$a[2],'parent_id'=>$parent]);
            $byCode[$a[0]] = $acc->id;
        }
        // Service Income alias used by BillingService
        ChartOfAccount::firstOrCreate(['code'=>'4010'], ['name'=>'Consultation Income','type'=>'Income']);
    }
}
