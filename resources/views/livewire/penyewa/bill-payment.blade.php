@php
    $header = 'Bayar Tagihan';
@endphp

<div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Tagihan</h3>
                </div>
                <div class="card-body">
                    @if(session()->has('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        {{ session('success') }}
                    </div>
                    @endif

                    <!-- Search -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" wire:model.live="search" class="form-control" placeholder="Cari kode tagihan...">
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Kode Tagihan</th>
                                    <th>Jumlah</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bills as $bill)
                                <tr>
                                    <td>{{ $bill->bill_code }}</td>
                                    <td>Rp {{ number_format($bill->total_amount, 0, ',', '.') }}</td>
                                    <td>{{ $bill->due_date ? date('d/m/Y', strtotime($bill->due_date)) : '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $bill->status === 'dibayar' ? 'success' : ($bill->status === 'verifikasi_tertunda' ? 'warning' : 'danger') }}">
                                            {{ ucfirst(str_replace('_', ' ', $bill->status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($bill->status === 'belum_dibayar')
                                        <button wire:click="selectBill({{ $bill->id }})" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#uploadModal">
                                            <i class="fas fa-upload"></i> Upload Bukti
                                        </button>
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada tagihan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $bills->links() }}
                    </div>
            </div>
        </div>
    </div>
</div>    <!-- Upload Modal -->
    @if($selectedBill)
    <div class="modal fade" id="uploadModal" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Upload Bukti Pembayaran</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form wire:submit.prevent="uploadProof">
                    <div class="modal-body">
                        <p><strong>Kode:</strong> {{ $selectedBill->bill_code }}</p>
                        <p><strong>Jumlah:</strong> Rp {{ number_format($selectedBill->total_amount, 0, ',', '.') }}</p>
                        
                        <div class="form-group">
                            <label>Bukti Pembayaran <span class="text-danger">*</span></label>
                            <input type="file" wire:model="payment_proof" class="form-control @error('payment_proof') is-invalid @enderror" accept="image/*" required>
                            @error('payment_proof') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
