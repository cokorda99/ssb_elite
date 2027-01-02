<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class SppInvoice extends Model
{
    protected $fillable = ['student_id','billing_month','billing_year','amount','due_date','proof_path','proof_amount','proof_status','proof_uploaded_at','proof_note'];
    protected $casts = ['due_date'=>'date','amount'=>'integer','proof_uploaded_at'=>'datetime'];
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
    public function payments(): HasMany { return $this->hasMany(SppPayment::class, 'invoice_id'); }
    public function getPaidAmountAttribute(): int { return (int) $this->payments()->sum('amount'); }
    public function getRemainingAmountAttribute(): int { return max(0, (int)$this->amount - $this->paid_amount); }
    public function getPaymentStatusAttribute(): string {
        if ($this->paid_amount <= 0) return 'Belum Bayar';
        return $this->paid_amount >= $this->amount ? 'Lunas' : 'Sebagian';
    }
}
