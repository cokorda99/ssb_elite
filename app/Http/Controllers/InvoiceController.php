<?php

namespace App\Http\Controllers;

use App\Models\SppInvoice;
use App\Models\Student;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $r)
    {
        $month = (int) $r->get('month', now()->month);
        $year = (int) $r->get('year', now()->year);
        $invoices = SppInvoice::with(['student.ageGroup', 'payments'])
            ->where('billing_month', $month)
            ->where('billing_year', $year)
            ->latest()->paginate(20)->withQueryString();

        return view('invoices.index', compact('invoices', 'month', 'year'));
    }

    public function generate(Request $r)
    {
        $data = $r->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2100',
            'due_date' => 'required|date',
        ]);

        // SPP diambil dari nominal individual siswa. Kelompok usia tidak menentukan biaya.
        $students = Student::where('status', 'aktif')->where('monthly_spp', '>', 0)->get();
        $created = 0;

        foreach ($students as $student) {
            $invoice = SppInvoice::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'billing_month' => $data['month'],
                    'billing_year' => $data['year'],
                ],
                [
                    'amount' => $student->monthly_spp,
                    'due_date' => $data['due_date'],
                ]
            );

            if ($invoice->wasRecentlyCreated) {
                $created++;
            }
        }

        $missingFee = Student::where('status', 'aktif')->where('monthly_spp', '<=', 0)->count();
        $message = "Berhasil membuat {$created} tagihan baru berdasarkan nominal SPP masing-masing siswa. Tagihan yang sudah ada tidak diubah.";

        if ($missingFee > 0) {
            $message .= " {$missingFee} siswa dilewati karena nominal SPP belum diisi.";
        }

        return back()->with('success', $message);
    }
}
