<?php
namespace App\Http\Controllers;
use App\Models\SppInvoice;
use Illuminate\Http\Request;
class PaymentController extends Controller
{
    public function index(Request $r)
    {
        $invoices=SppInvoice::with(['student','payments'])->when($r->status==='unpaid',fn($q)=>$q->whereDoesntHave('payments'))->when($r->status==='proof',fn($q)=>$q->where('proof_status','pending'))->when($r->search,fn($q)=>$q->whereHas('student',fn($s)=>$s->where('full_name','like','%'.$r->search.'%')->orWhere('student_code','like','%'.$r->search.'%')))->latest()->paginate(20)->withQueryString();
        return view('payments.index',compact('invoices'));
    }
    public function show(SppInvoice $invoice) { $invoice->load(['student.ageGroup','payments']); return view('payments.show',compact('invoice')); }
    public function store(Request $r,SppInvoice $invoice)
    {
        $data=$r->validate(['amount'=>'required|integer|min:1','payment_date'=>'required|date','method'=>'required|in:tunai,transfer','reference'=>'nullable|string|max:100','notes'=>'nullable|string|max:500']);
        if($data['amount']>$invoice->remaining_amount) return back()->withErrors(['amount'=>'Nominal pembayaran melebihi sisa tagihan.'])->withInput();
        $data['received_by']=$r->user()->name; $invoice->payments()->create($data); return redirect()->route('payments.show',$invoice)->with('success','Pembayaran berhasil dicatat.');
    }
    public function verifyProof(Request $request,SppInvoice $invoice)
    {
        $data=$request->validate(['decision'=>'required|in:approved,rejected','proof_note'=>'nullable|string|max:1000']);
        if($invoice->proof_status!=='pending' || !$invoice->proof_path) return back()->with('error','Tidak ada bukti pembayaran yang menunggu verifikasi.');
        if($data['decision']==='approved'){
            $invoice->load('payments'); $amount=min((int)$invoice->proof_amount, $invoice->remaining_amount);
            if($amount>0) $invoice->payments()->create(['amount'=>$amount,'payment_date'=>today(),'method'=>'transfer','reference'=>'Upload bukti orang tua','notes'=>$data['proof_note']??'Diverifikasi melalui portal orang tua','received_by'=>$request->user()->name]);
        }
        $invoice->update(['proof_status'=>$data['decision'],'proof_note'=>$data['proof_note']??$invoice->proof_note]);
        return back()->with('success',$data['decision']==='approved'?'Bukti disetujui dan pembayaran dicatat.':'Bukti ditolak. Orang tua dapat mengunggah ulang.');
    }
}
