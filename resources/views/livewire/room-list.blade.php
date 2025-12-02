<div>
        <!-- Filter Section -->
        <div class="filter-card">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Cari Kamar</label>
                    <input type="text" wire:model.live="search" class="form-control" placeholder="Nama kamar...">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Harga Min</label>
                    <input type="number" wire:model.live="minPrice" class="form-control" placeholder="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Harga Max</label>
                    <input type="number" wire:model.live="maxPrice" class="form-control" placeholder="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select wire:model.live="statusFilter" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="tersedia">Tersedia</option>
                        <option value="terisi">Terisi</option>
                        <option value="perawatan">Perawatan</option>
                        <option value="sudah_dipesan">Sudah Dipesan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">&nbsp;</label>
                    <button wire:click="resetFilters" class="btn btn-secondary w-100">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Room Cards -->
        <div class="row">
            @forelse($rooms as $room)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="room-card">
                    <div class="room-image d-flex align-items-center justify-content-center">
                        @if($room->main_image_url)
                            <img src="{{ Storage::url($room->main_image_url) }}" alt="{{ $room->name }}" class="room-image">
                        @else
                            <div class="text-center p-4">
                                <i class="fas fa-door-open fa-4x text-primary"></i>
                            </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="card-title mb-2">{{ $room->name }}</h5>
                        <p class="card-text text-muted small mb-3">{{ Str::limit($room->description, 80) }}</p>
                        
                        @if($room->size)
                        <div class="mb-2">
                            <i class="fas fa-ruler-combined text-primary"></i>
                            <span class="ms-2 small">{{ $room->size }}</span>
                        </div>
                        @endif
                        
                        @if($room->fasilitas)
                        <div class="mb-3">
                            <i class="fas fa-check-circle text-success"></i>
                            <span class="ms-2 small">{{ Str::limit($room->fasilitas, 50) }}</span>
                        </div>
                        @endif
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="price-badge">Rp {{ number_format($room->price, 0, ',', '.') }}/bln</span>
                            <span class="status-badge bg-{{ $room->status === 'tersedia' ? 'success' : 'secondary' }}">
                                @if($room->status === 'tersedia')
                                    Tersedia
                                @elseif($room->status === 'terisi')
                                    Terisi
                                @elseif($room->status === 'perawatan')
                                    Perawatan
                                @else
                                    Dipesan
                                @endif
                            </span>
                        </div>
                        
                        @if($room->stok > 0)
                            <small class="text-muted d-block mb-2">Stok: {{ $room->stok }} unit</small>
                        @endif
                        
                        @if($room->status === 'tersedia' && $room->stok > 0)
                            @auth
                                <a href="{{ route('rooms.book', $room->id) }}" class="btn-book">
                                    <i class="fas fa-calendar-check me-2"></i>Booking Sekarang
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn-book">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login untuk Booking
                                </a>
                            @endauth
                        @else
                            <button class="btn-book" disabled>
                                <i class="fas fa-times-circle me-2"></i>Tidak Tersedia
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-search fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Tidak ada kamar yang sesuai dengan pencarian</h4>
                    <p class="text-muted">Coba ubah filter pencarian Anda</p>
                    <button wire:click="resetFilters" class="btn btn-primary mt-3">
                        <i class="fas fa-redo me-2"></i>Reset Filter
                    </button>
                </div>
            </div>
            @endforelse
        </div>

    <!-- Pagination -->
    @if($rooms->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $rooms->links() }}
    </div>
    @endif
</div>
