<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PaymentProofs;
use App\Models\Bills;

class PaymentProofVerification extends Component
{
    use WithPagination;

    public $selectedProof;
    public $admin_notes;

    protected $paginationTheme = 'bootstrap';

    public function selectProof($proofId)
    {
        $this->selectedProof = PaymentProofs::with(['user', 'bill'])->findOrFail($proofId);
    }

    public function approveProof()
    {
        $this->selectedProof->update([
            'status' => 'terverifikasi',
            'admin_notes' => $this->admin_notes,
        ]);

        $this->selectedProof->bill->update([
            'status' => 'dibayar',
            'payment_date' => now(),
        ]);

        session()->flash('message', 'Bukti pembayaran disetujui!');
        $this->reset(['selectedProof', 'admin_notes']);
    }

    public function rejectProof()
    {
        $this->validate([
            'admin_notes' => 'required|string',
        ]);

        $this->selectedProof->update([
            'status' => 'ditolak',
            'admin_notes' => $this->admin_notes,
        ]);

        $this->selectedProof->bill->update([
            'status' => 'belum_dibayar',
        ]);

        session()->flash('message', 'Bukti pembayaran ditolak!');
        $this->reset(['selectedProof', 'admin_notes']);
    }

    public function closeModal()
    {
        $this->reset(['selectedProof', 'admin_notes']);
    }

    public $search = '';
    public $statusFilter = '';

    public function render()
    {
        $paymentProofs = PaymentProofs::when($this->search, function ($query) {
                $query->where('payment_code', 'like', '%' . $this->search . '%')
                    ->orWhereHas('user', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('bill', function ($q) {
                        $q->where('bill_code', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->with(['user', 'bill'])
            ->latest()
            ->paginate(10);

        return view('livewire.admin.payment-proof-verification', compact('paymentProofs'));
    }
}
