<?php
namespace App\Services;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

/** Automatic double-entry posting for billing, pharmacy, payroll and suppliers.
 *  Account codes (see ChartOfAccountsSeeder): 1010 Cash, 1020 Bank, 1110 Patient Receivable,
 *  1120 Pharmacy Inventory, 1210 Supplier Payable, 1310 Patient Advance Liability,
 *  2110 Doctor Payable, 2120 Salary Payable, 4010 Service Income, 4060 Pharmacy Sales,
 *  5010 Salary Expense, 5020 Doctor Commission, 5030 Cost of Goods Sold. */
class BillingService
{
    public function __construct(protected AccountingService $accounting) {}

    protected function line(string $code, float $debit = 0, float $credit = 0, ?string $narration = null): array
    {
        $id = $this->accounting->accountIdByCode($code);
        if (!$id) throw new \RuntimeException("Chart of Accounts missing code {$code}. Run ChartOfAccountsSeeder.");
        return ['account_id'=>$id,'debit'=>$debit,'credit'=>$credit,'narration'=>$narration];
    }

    /** Prompt example: service Tk 10,000 — Dr Cash 6,000 + Patient Receivable 4,000 / Cr Service Income 10,000 */
    public function postServiceBilling(Invoice $invoice, float $cashPaid): void
    {
        $total = (float)$invoice->total_amount; $due = $total - $cashPaid;
        $lines = [];
        if ($cashPaid > 0) $lines[] = $this->line('1010', $cashPaid, 0, 'Cash received — Invoice '.$invoice->invoice_number);
        if ($due > 0) $lines[] = $this->line('1110', $due, 0, 'Patient receivable — Invoice '.$invoice->invoice_number);
        $lines[] = $this->line('4010', 0, $total, 'Hospital service income — Invoice '.$invoice->invoice_number);
        $this->accounting->postVoucher(['type'=>'sales','reference'=>$invoice->invoice_number,'narration'=>'Service billing '.$invoice->invoice_number], $lines);
    }

    public function postDueCollection(Payment $payment): void
    {
        $this->accounting->postVoucher(['type'=>'receipt','reference'=>$payment->transaction_reference ?? ('PAY-'.$payment->id),'narration'=>'Patient due collection — Invoice '.($payment->invoice?->invoice_number ?? $payment->invoice_id)], [
            $this->line('1010', (float)$payment->amount, 0),
            $this->line('1110', 0, (float)$payment->amount),
        ]);
    }

    public function postPatientAdvance(float $amount, string $reference): void
    {
        $this->accounting->postVoucher(['type'=>'receipt','reference'=>$reference,'narration'=>'Patient advance received'], [
            $this->line('1010', $amount, 0), $this->line('1310', 0, $amount),
        ]);
    }

    public function postMedicinePurchase(float $amount, bool $onCredit, string $reference): void
    {
        $this->accounting->postVoucher(['type'=>'purchase','reference'=>$reference,'narration'=>'Medicine purchase'], [
            $this->line('1120', $amount, 0),
            $onCredit ? $this->line('1210', 0, $amount) : $this->line('1010', 0, $amount),
        ]);
    }

    /** Pharmacy sale + COGS: Dr Cash/Receivable / Cr Sales; Dr COGS / Cr Pharmacy Inventory */
    public function postPharmacySale(float $saleAmount, float $costAmount, float $cashPaid, string $reference): void
    {
        $due = $saleAmount - $cashPaid; $lines = [];
        if ($cashPaid > 0) $lines[] = $this->line('1010', $cashPaid, 0);
        if ($due > 0) $lines[] = $this->line('1110', $due, 0);
        $lines[] = $this->line('4060', 0, $saleAmount);
        $this->accounting->postVoucher(['type'=>'sales','reference'=>$reference,'narration'=>'Pharmacy sale'], $lines);
        if ($costAmount > 0) {
            $this->accounting->postVoucher(['type'=>'journal','reference'=>$reference.'-COGS','narration'=>'Cost of goods sold'], [
                $this->line('5030', $costAmount, 0), $this->line('1120', 0, $costAmount),
            ]);
        }
    }

    public function postSupplierPayment(float $amount, string $reference): void
    {
        $this->accounting->postVoucher(['type'=>'payment','reference'=>$reference,'narration'=>'Supplier payment'], [
            $this->line('1210', $amount, 0), $this->line('1010', 0, $amount),
        ]);
    }

    public function postSalary(float $amount, bool $paidNow, string $reference): void
    {
        $this->accounting->postVoucher(['type'=>'payment','reference'=>$reference,'narration'=>'Employee salary'], [
            $this->line('5010', $amount, 0),
            $paidNow ? $this->line('1010', 0, $amount) : $this->line('2120', 0, $amount),
        ]);
    }

    public function postDoctorCommission(float $amount, string $reference): void
    {
        $this->accounting->postVoucher(['type'=>'journal','reference'=>$reference,'narration'=>'Doctor commission'], [
            $this->line('5020', $amount, 0), $this->line('2110', 0, $amount),
        ]);
    }
}
