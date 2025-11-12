<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('user', 'room')->latest()->paginate(10);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,canceled']);
        $booking->update(['status' => $request->status]);
        
        $message = $request->status == 'confirmed' ? 'Pemesanan dikonfirmasi!' : 'Pemesanan dibatalkan!';
        return redirect()->back()->with('success', $message);
    }
}