<?php
namespace App\Http\Controllers;
use App\Models\AccountingVoucher;
use App\Models\ChartOfAccount;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\AccountingService;
use Illuminate\Http\Request;

class AccountingController extends Controller
{
    public function __construct(protected AccountingService $accounting) {}

    public function index()
    {
        $tb = $this->accounting->trialBalance();
        return view('accounting.dashboard', [
            'totalDebit' => $tb['total_debit'], 'totalCredit' => $tb['total_credit'],
            'balanced' => $tb['balanced'],
            'vouchers' => AccountingVoucher::latest()->take(10)->get(),
            'accounts' => ChartOfAccount::count(),
            'receivable' => (float) Invoice::sum('due_amount'),
        ]);
    }

    public function chartOfAccounts()
    {
        $accounts = ChartOfAccount::orderBy('code')->paginate(25);
        return view('accounting.chart', compact('accounts'));
    }

    public function vouchers(Request $request)
    {
        $vouchers = AccountingVoucher::with('entries.account')->latest()->paginate(15);
        return view('accounting.vouchers', compact('vouchers'));
    }

    public function createVoucher(string $type)
    {
        $accounts = ChartOfAccount::orderBy('code')->get();
        return view('accounting.create-voucher', ['type'=>$type,'accounts'=>$accounts]);
    }

    public function storeVoucher(Request $request)
    {
        $data = $request->validate([
            'type'=>'required|string','voucher_date'=>'required|date','narration'=>'nullable|string',
            'lines'=>'required|array|min:2','lines.*.account_id'=>'required|exists:chart_of_accounts,id',
            'lines.*.debit'=>'nullable|numeric|min:0','lines.*.credit'=>'nullable|numeric|min:0',
        ]);
        $lines = array_map(fn($l)=>['account_id'=>$l['account_id'],'debit'=>$l['debit']??0,'credit'=>$l['credit']??0,'narration'=>$data['narration']??null], $data['lines']);
        try {
            $voucher = $this->accounting->postVoucher($data, $lines);
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['lines'=>$e->getMessage()])->withInput();
        }
        return redirect()->route('accounting.voucher-register')->with('success', 'Voucher '.$voucher->voucher_number.' posted (balanced).');
    }

    public function reverseVoucher(AccountingVoucher $voucher)
    {
        try { $rev = $this->accounting->reverseVoucher($voucher); }
        catch (\InvalidArgumentException $e) { return back()->withErrors(['voucher'=>$e->getMessage()]); }
        return redirect()->route('accounting.voucher-register')->with('success', 'Voucher reversed as '.$rev->voucher_number.'.');
    }

    public function trialBalance()
    {
        $tb = $this->accounting->trialBalance();
        $accounts = ChartOfAccount::orderBy('code')->get()->keyBy('id');
        return view('accounting.trial-balance', ['rows'=>$tb['rows'],'accounts'=>$accounts,'totalDebit'=>$tb['total_debit'],'totalCredit'=>$tb['total_credit'],'balanced'=>$tb['balanced']]);
    }

    public function generalLedger(Request $request)
    {
        $lines = \App\Models\JournalEntryLine::with(['account','journalEntry'])->latest()->paginate(20);
        return view('accounting.ledger', compact('lines'));
    }

    public function report(string $type)
    {
        $tb = $this->accounting->trialBalance();
        $accounts = ChartOfAccount::orderBy('code')->get();
        $title = ucwords(str_replace('-', ' ', $type));
        return view('accounting.report', compact('title','type','tb','accounts'));
    }
}
