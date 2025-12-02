<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Bookings;
use App\Models\Rooms;
use App\Models\User;

class BookingManagement extends Component
{
    use WithPagination;

    public $showModal = false;
    public $showDetailModal = false;
    public $search = '';
    public $statusFilter = '';
    public $bookingId;
    public $selectedBooking;
    
    // Form fields
    public $user_id, $room_id, $duration_in_months, $planned_check_in_date, $notes;
    public $editMode = false;

    protected $paginationTheme = 'bootstrap';

    protected $rules = [
        'user_id' => 'required|exists:users,id',
        'room_id' => 'required|exists:rooms,id',
        'duration_in_months' => 'required|integer|min:1',
        'planned_check_in_date' => 'required|date',
        'notes' => 'nullable|string',
    ];

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->user_id = '';
        $this->room_id = '';
        $this->duration_in_months = 1;
        $this->planned_check_in_date = '';
        $this->notes = '';
        $this->editMode = false;
        $this->bookingId = null;
        $this->resetErrorBag();
    }

    public function save()
    {
        $this->validate();

        $room = Rooms::findOrFail($this->room_id);
        $totalPrice = $room->price * $this->duration_in_months;

        $data = [
            'user_id' => $this->user_id,
            'room_id' => $this->room_id,
            'booking_code' => 'BOOK-' . time() . rand(1000, 9999),
            'duration_in_months' => $this->duration_in_months,
            'total_price' => $totalPrice,
            'planned_check_in_date' => $this->planned_check_in_date,
            'notes' => $this->notes,
            'status' => 'pending',
        ];

        if ($this->editMode) {
            $booking = Bookings::find($this->bookingId);
            $booking->update($data);
            session()->flash('message', 'Booking berhasil diupdate.');
        } else {
            Bookings::create($data);
            session()->flash('message', 'Booking berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function edit($id)
    {
        $booking = Bookings::findOrFail($id);
        $this->bookingId = $id;
        $this->user_id = $booking->user_id;
        $this->room_id = $booking->room_id;
        $this->duration_in_months = $booking->duration_in_months;
        $this->planned_check_in_date = $booking->planned_check_in_date;
        $this->notes = $booking->notes;
        $this->editMode = true;
        $this->showModal = true;
    }

    public function viewDetail($id)
    {
        $this->selectedBooking = Bookings::with(['user', 'room'])->findOrFail($id);
        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedBooking = null;
    }

    public function updateStatus($id, $status)
    {
        $booking = Bookings::findOrFail($id);
        $booking->update(['status' => $status]);
        
        if ($status == 'dikonfirmasi') {
            // Update room status to sudah_dipesan
            $booking->room->update(['status' => 'sudah_dipesan']);
        }
        
        session()->flash('message', 'Status booking berhasil diupdate.');
    }

    public function delete($id)
    {
        Bookings::find($id)->delete();
        session()->flash('message', 'Booking berhasil dihapus.');
    }

    public function render()
    {
        $bookings = Bookings::with(['user', 'room'])
            ->when($this->search, function ($query) {
                $query->where('booking_code', 'like', '%' . $this->search . '%')
                    ->orWhereHas('user', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('room', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        $users = User::where('role', 'penyewa')->get();
        $rooms = Rooms::where('status', 'tersedia')->get();

        return view('livewire.admin.booking-management', [
            'bookings' => $bookings,
            'users' => $users,
            'rooms' => $rooms,
        ]);
    }
}
