<?php

namespace App\Livewire\Penyewa;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\Bills;
use App\Models\PaymentProofs;
use Illuminate\Support\Facades\Auth;

class BillPayment extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $selectedBill;
    public $payment_proof;

    protected $paginationTheme = 'bootstrap';

    protected $rules = [
        'payment_proof' => 'required|image|max:2048',
    ];

    public function selectBill($billId)
    {
        $this->selectedBill = Bills::findOrFail($billId);
    }

    public function uploadProof()
    {
        $this->validate();

        $proofPath = $this->payment_proof->store('payment-proofs', 'public');

        PaymentProofs::create([
            'user_id' => Auth::id(),
            'bill_id' => $this->selectedBill->id,
            'payment_proof_url' => $proofPath,
            'status' => 'tertunda',
        ]);

        $this->selectedBill->update([
            'status' => 'verifikasi_tertunda',
        ]);

        session()->flash('success', 'Bukti pembayaran berhasil diunggah!');
        $this->reset(['selectedBill', 'payment_proof']);
    }

    public function render()
    {
        $bills = Bills::where('user_id', Auth::id())
            ->when($this->search, function ($query) {
                $query->where('bill_code', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.penyewa.bill-payment', compact('bills'));
    }
}
