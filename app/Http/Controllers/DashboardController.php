<?php
namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\AgeGroup;
use App\Models\SppInvoice;
use Carbon\Carbon;
class DashboardController extends Controller
{
    public function __invoke() {
        $month = now()->month; $year = now()->year;
        $invoices = SppInvoice::with(['student','payments'])->where('billing_month',$month)->where('billing_year',$year)->get();
        $paid = $invoices->sum(fn($i)=>$i->paid_amount);
        $billed = $invoices->sum('amount');
        $unpaidCount = $invoices->filter(fn($i)=>$i->remaining_amount > 0)->count();
        $recent = SppInvoice::with(['student','payments'])->latest()->take(7)->get();
        return view('dashboard', [
            'studentCount'=>Student::where('status','aktif')->count(), 'groupCount'=>AgeGroup::where('is_active',true)->count(),
            'paid'=>$paid,'billed'=>$billed,'unpaidCount'=>$unpaidCount,'recent'=>$recent,
        ]);
    }
}
