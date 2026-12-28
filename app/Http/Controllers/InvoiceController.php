<?php
namespace App\Http\Controllers;
use App\Models\SppInvoice;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;
class InvoiceController extends Controller
{
    public function index(Request $r) { $month=(int)$r->get('month',now()->month); $year=(int)$r->get('year',now()->year); $invoices=SppInvoice::with(['student.ageGroup','payments'])->where('billing_month',$month)->where('billing_year',$year)->latest()->paginate(20)->withQueryString(); return view('invoices.index',compact('invoices','month','year')); }
    public function generate(Request $r) { $data=$r->validate(['month'=>'required|integer|min:1|max:12','year'=>'required|integer|min:2020|max:2100','due_date'=>'required|date']); $students=Student::with('ageGroup')->where('status','aktif')->get(); $created=0; foreach($students as $s) { if(!$s->ageGroup) continue; $invoice=SppInvoice::firstOrCreate(['student_id'=>$s->id,'billing_month'=>$data['month'],'billing_year'=>$data['year']],['amount'=>$s->ageGroup->monthly_fee,'due_date'=>$data['due_date']]); if($invoice->wasRecentlyCreated) $created++; } return back()->with('success',"Berhasil membuat {$created} tagihan baru. Tagihan yang sudah ada tidak diduplikasi."); }
}
