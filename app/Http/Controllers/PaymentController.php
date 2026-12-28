<?php
namespace App\Http\Controllers;
use App\Models\SppInvoice;
use Illuminate\Http\Request;
class PaymentController extends Controller
{
    public function index(Request $r) { $invoices=SppInvoice::with(['student','payments'])->when($r->status==='unpaid',fn($q)=>$q->whereDoesntHave('payments'))->when($r->search,fn($q)=>$q->whereHas('student',fn($s)=>$s->where('full_name','like','%'.$r->search.'%')))->latest()->paginate(20)->withQueryString(); return view('payments.index',compact('invoices')); }
    public function show(SppInvoice $invoice) { $invoice->load(['student.ageGroup','payments']); return view('payments.show',compact('invoice')); }
    public function store(Request $r,SppInvoice $invoice) { $data=$r->validate(['amount'=>'required|integer|min:1','payment_date'=>'required|date','method'=>'required|in:tunai,transfer','reference'=>'nullable|string|max:100','notes'=>'nullable|string|max:500']); $remaining=$invoice->remaining_amount; if($data['amount']>$remaining) return back()->withErrors(['amount'=>'Nominal pembayaran melebihi sisa tagihan.'])->withInput(); $data['received_by']=$r->user()->name; $invoice->payments()->create($data); return redirect()->route('payments.show',$invoice)->with('success','Pembayaran berhasil dicatat.'); }
}
