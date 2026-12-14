<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class JournalEntry extends Model
{
    use HasFactory;
    protected $table = 'journal_entries';
    protected $fillable = ['branch_id','reference','entry_date','narration','total_debit','total_credit','source_type','source_id','status'];
    protected $casts = ['created_at'=>'datetime','updated_at'=>'datetime'];

    public function lines(){ return $this->hasMany(JournalEntryLine::class,'journal_entry_id'); }
}
