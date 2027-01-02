<?php
namespace App\Http\Controllers\ParentPortal;
use App\Http\Controllers\Controller;
use App\Models\SppInvoice;
use Illuminate\Http\Request;
class ParentInvoiceController extends Controller
{
    public function index()
    {
        $invoices = SppInvoice::with('payments')->where('student_id', session('parent_student_id'))->latest('billing_year')->latest('billing_month')->paginate(15);
        return view('parent.invoices.index', compact('invoices'));
    }
    public function upload(Request $request, SppInvoice $invoice)
    {
        abort_unless((int)$invoice->student_id === (int)session('parent_student_id'), 403);
        if ($invoice->remaining_amount <= 0) return back()->with('error', 'Tagihan ini sudah lunas.');
        $data = $request->validate(['proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', 'proof_amount' => 'required|integer|min:1|max:'.$invoice->remaining_amount, 'proof_note' => 'nullable|string|max:1000']);
        if ($invoice->proof_path && \Storage::disk('public')->exists($invoice->proof_path)) \Storage::disk('public')->delete($invoice->proof_path);
        $invoice->update([
            'proof_path' => $data['proof']->store('payment-proofs/'.$invoice->student_id, 'public'),
            'proof_amount' => $data['proof_amount'],
            'proof_status' => 'pending',
            'proof_uploaded_at' => now(),
            'proof_note' => $data['proof_note'] ?? null,
        ]);
        return back()->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi admin.');
    }
}
