<?php
namespace App\Services;
use App\Models\AccountingVoucher;
use App\Models\AccountingVoucherEntry;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AccountingService
{
    public function accountIdByCode(string $code): ?int
    {
        return ChartOfAccount::where('code', $code)->value('id');
    }

    /** Post a balanced voucher. $lines = [['account_id'=>..,'debit'=>..,'credit'=>..,'narration'=>..], ...] */
    public function postVoucher(array $data, array $lines, ?int $userId = null): AccountingVoucher
    {
        $this->validateLines($lines);
        return DB::transaction(function () use ($data, $lines, $userId) {
            $voucher = AccountingVoucher::create([
                'branch_id' => $data['branch_id'] ?? \App\Models\Branch::query()->value('id'),
                'voucher_number' => $data['voucher_number'] ?? $this->nextVoucherNumber($data['type'] ?? 'journal'),
                'type' => $data['type'] ?? 'journal',
                'voucher_date' => $data['voucher_date'] ?? now()->toDateString(),
                'reference' => $data['reference'] ?? null,
                'narration' => $data['narration'] ?? null,
                'total_debit' => collect($lines)->sum('debit'),
                'total_credit' => collect($lines)->sum('credit'),
                'status' => 'posted',
                'created_by' => $userId ?? auth()->id(),
                'approved_by' => $userId ?? auth()->id(),
            ]);
            foreach ($lines as $l) {
                AccountingVoucherEntry::create([
                    'voucher_id' => $voucher->id,
                    'account_id' => $l['account_id'],
                    'debit' => $l['debit'] ?? 0,
                    'credit' => $l['credit'] ?? 0,
                    'narration' => $l['narration'] ?? $voucher->narration,
                ]);
            }
            $this->createJournalEntry($voucher, $lines);
            return $voucher->fresh();
        });
    }

    public function createDraft(array $data, array $lines, ?int $userId = null): AccountingVoucher
    {
        $this->validateLines($lines);
        return DB::transaction(function () use ($data, $lines, $userId) {
            $voucher = AccountingVoucher::create([
                'branch_id' => $data['branch_id'] ?? \App\Models\Branch::query()->value('id'),
                'voucher_number' => $data['voucher_number'] ?? $this->nextVoucherNumber($data['type'] ?? 'journal'),
                'type' => $data['type'] ?? 'journal',
                'voucher_date' => $data['voucher_date'] ?? now()->toDateString(),
                'reference' => $data['reference'] ?? null,
                'narration' => $data['narration'] ?? null,
                'total_debit' => collect($lines)->sum('debit'),
                'total_credit' => collect($lines)->sum('credit'),
                'status' => 'draft',
                'created_by' => $userId ?? auth()->id(),
            ]);
            foreach ($lines as $l) {
                AccountingVoucherEntry::create(['voucher_id'=>$voucher->id,'account_id'=>$l['account_id'],'debit'=>$l['debit']??0,'credit'=>$l['credit']??0,'narration'=>$l['narration']??null]);
            }
            return $voucher->fresh();
        });
    }

    /** Post a draft. Drafts never affect financial statements until posted. */
    public function approveAndPost(AccountingVoucher $voucher, ?int $userId = null): AccountingVoucher
    {
        if ($voucher->status === 'posted') throw new InvalidArgumentException('Voucher is already posted.');
        $lines = $voucher->entries->map(fn($e)=>['account_id'=>$e->account_id,'debit'=>$e->debit,'credit'=>$e->credit,'narration'=>$e->narration])->all();
        $this->validateLines($lines);
        return DB::transaction(function () use ($voucher, $lines, $userId) {
            $voucher->update(['status'=>'posted','approved_by'=>$userId ?? auth()->id()]);
            $this->createJournalEntry($voucher, $lines);
            return $voucher->fresh();
        });
    }

    /** Posted vouchers are never edited/deleted directly: reverse them instead. */
    public function reverseVoucher(AccountingVoucher $voucher, string $reason = 'Reversal'): AccountingVoucher
    {
        if ($voucher->status !== 'posted') throw new InvalidArgumentException('Only posted vouchers can be reversed.');
        if (AccountingVoucher::where('reference', 'REV-'.$voucher->voucher_number)->exists()) {
            throw new InvalidArgumentException('Voucher has already been reversed (duplicate posting prevented).');
        }
        $lines = $voucher->entries->map(fn($e)=>['account_id'=>$e->account_id,'debit'=>$e->credit,'credit'=>$e->debit,'narration'=>'Reversal: '.($e->narration ?? $voucher->narration)])->all();
        $reversal = $this->postVoucher([
            'type' => $voucher->type, 'voucher_date' => now()->toDateString(),
            'reference' => 'REV-'.$voucher->voucher_number, 'narration' => $reason.' of '.$voucher->voucher_number,
        ], $lines);
        $voucher->update(['status'=>'reversed']);
        return $reversal;
    }

    public function validateLines(array $lines): void
    {
        if (count($lines) < 2) throw new InvalidArgumentException('Every posted voucher must have at least two journal lines.');
        $debit = 0; $credit = 0;
        foreach ($lines as $l) {
            if (empty($l['account_id'])) throw new InvalidArgumentException('Each journal line must reference an account.');
            $debit += (float)($l['debit'] ?? 0); $credit += (float)($l['credit'] ?? 0);
        }
        if (abs($debit - $credit) > 0.009) throw new InvalidArgumentException("Unbalanced voucher: total debit ({$debit}) must equal total credit ({$credit}).");
        if ($debit <= 0) throw new InvalidArgumentException('Voucher total must be greater than zero.');
    }

    protected function createJournalEntry(AccountingVoucher $voucher, array $lines): JournalEntry
    {
        $je = JournalEntry::create([
            'branch_id'=>$voucher->branch_id,'reference'=>$voucher->voucher_number,
            'entry_date'=>$voucher->voucher_date,'narration'=>$voucher->narration,
            'total_debit'=>$voucher->total_debit,'total_credit'=>$voucher->total_credit,
            'source_type'=>AccountingVoucher::class,'source_id'=>$voucher->id,'status'=>'posted',
        ]);
        foreach ($lines as $l) {
            JournalEntryLine::create(['journal_entry_id'=>$je->id,'account_id'=>$l['account_id'],'debit'=>$l['debit']??0,'credit'=>$l['credit']??0,'narration'=>$l['narration']??null]);
        }
        return $je;
    }

    public function nextVoucherNumber(string $type): string
    {
        $prefix = strtoupper(substr($type,0,2)).'-';
        $count = AccountingVoucher::where('type',$type)->count() + 1;
        return $prefix.date('Y').'-'.str_pad((string)$count,5,'0',STR_PAD_LEFT);
    }

    /** Trial balance computed ONLY from posted journal entry lines. */
    public function trialBalance(?string $from = null, ?string $to = null): array
    {
        $q = JournalEntryLine::query()->join('journal_entries','journal_entries.id','=','journal_entry_lines.journal_entry_id')
            ->where('journal_entries.status','posted');
        if ($from) $q->where('journal_entries.entry_date','>=',$from);
        if ($to) $q->where('journal_entries.entry_date','<=',$to);
        $rows = $q->selectRaw('account_id, SUM(debit) as debit, SUM(credit) as credit')->groupBy('account_id')->get();
        $totalDebit = (float)$rows->sum('debit'); $totalCredit = (float)$rows->sum('credit');
        return ['rows'=>$rows,'total_debit'=>$totalDebit,'total_credit'=>$totalCredit,'balanced'=>abs($totalDebit-$totalCredit)<0.01];
    }

    public function accountBalance(int $accountId): float
    {
        $row = JournalEntryLine::join('journal_entries','journal_entries.id','=','journal_entry_lines.journal_entry_id')
            ->where('journal_entries.status','posted')->where('account_id',$accountId)
            ->selectRaw('SUM(debit) as d, SUM(credit) as c')->first();
        return (float)($row->d ?? 0) - (float)($row->c ?? 0);
    }
}
