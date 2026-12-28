<?php
namespace App\Http\Controllers;
use App\Models\SppInvoice;
use Illuminate\Http\Request;
class ReportController extends Controller
{
    public function index(Request $r) { $year=(int)$r->get('year',now()->year); $rows=[]; for($m=1;$m<=12;$m++){ $items=SppInvoice::with('payments')->where('billing_year',$year)->where('billing_month',$m)->get(); $rows[]=['month'=>\Carbon\Carbon::create($year,$m,1)->translatedFormat('F'),'billed'=>$items->sum('amount'),'paid'=>$items->sum(fn($i)=>$i->paid_amount),'outstanding'=>$items->sum(fn($i)=>$i->remaining_amount),'count'=>$items->count()]; } return view('reports.index',compact('rows','year')); }
}
