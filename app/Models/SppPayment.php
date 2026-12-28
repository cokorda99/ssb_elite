<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class SppPayment extends Model
{
    protected $fillable = ['invoice_id','amount','payment_date','method','reference','notes','received_by'];
    protected $casts = ['payment_date'=>'date','amount'=>'integer'];
    public function invoice(): BelongsTo { return $this->belongsTo(SppInvoice::class, 'invoice_id'); }
}
