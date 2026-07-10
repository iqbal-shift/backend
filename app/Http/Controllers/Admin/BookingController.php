<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use App\Models\FutsalVenue;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * List all bookings with search/filters
     */
    public function index(Request $request)
    {
        $query = Booking::with('field.venue')->orderBy('date', 'desc')->orderBy('start_time', 'desc');

        // Filter by Date
        if ($request->filled('date')) {
            $query->where('date', $request->query('date'));
        }

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        // Search by Code, Name, WhatsApp
        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_whatsapp', 'like', "%{$search}%");
            });
        }

        // Filter by Venue
        if ($request->filled('venue_id')) {
            $venueId = $request->query('venue_id');
            $query->whereHas('field', function($q) use ($venueId) {
                $q->where('futsal_venue_id', $venueId);
            });
        }

        $bookings = $query->paginate(15)->withQueryString();
        $venues = FutsalVenue::all();

        return view('admin.bookings.index', compact('bookings', 'venues'));
    }

    /**
     * View booking detail
     */
    public function show($id)
    {
        $booking = Booking::with('field.venue')->findOrFail($id);
        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Update booking status
     */
    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:waiting_confirmation,accepted,rejected,completed',
        ]);

        $booking->update([
            'status' => $request->input('status')
        ]);

        return redirect()->route('admin.bookings.show', $booking->id)
            ->with('success', 'Status booking berhasil diubah menjadi: ' . ucfirst(str_replace('_', ' ', $booking->status)));
    }

    /**
     * Calendar view of bookings
     */
    public function calendar(Request $request)
    {
        $selectedDate = $request->query('date', Carbon::today()->format('Y-m-d'));
        
        // Fetch all fields
        $fields = Field::with('venue')->where('is_active', true)->get();

        // Fetch bookings for selected date
        $bookings = Booking::with('field')
            ->where('date', $selectedDate)
            ->whereIn('status', ['waiting_confirmation', 'accepted', 'completed'])
            ->get();

        // Build timetable: 08:00 - 23:00
        $timetable = [];
        for ($h = 8; $h < 23; $h++) {
            $start = sprintf('%02d:00', $h);
            $end = sprintf('%02d:00', $h + 1);
            $timeSlot = "{$start} - {$end}";
            
            $fieldSchedules = [];
            foreach ($fields as $field) {
                $matchedBooking = null;
                foreach ($bookings as $booking) {
                    if ($booking->field_id === $field->id) {
                        $bStart = substr($booking->start_time, 0, 5);
                        $bEnd = substr($booking->end_time, 0, 5);
                        if ($bStart < $end && $bEnd > $start) {
                            $matchedBooking = $booking;
                            break;
                        }
                    }
                }
                $fieldSchedules[$field->id] = $matchedBooking;
            }

            $timetable[] = [
                'time' => $timeSlot,
                'fields' => $fieldSchedules
            ];
        }

        return view('admin.bookings.calendar', compact('timetable', 'fields', 'selectedDate'));
    }

    /**
     * Display reports page
     */
    public function report(Request $request)
    {
        $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Query bookings in date range
        $bookings = Booking::with('field.venue')
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        // Calculations
        $totalBookings = $bookings->count();
        
        $completedBookings = $bookings->filter(function($b) {
            return in_array($b->status, ['accepted', 'completed']);
        });
        
        $totalRevenue = $completedBookings->sum('total_price');
        $waitingConfirmations = $bookings->where('status', 'waiting_confirmation')->count();

        // Revenue per venue
        $revenuePerVenue = [];
        $venues = FutsalVenue::all();
        foreach ($venues as $venue) {
            $venueRevenue = $completedBookings->filter(function($b) use ($venue) {
                return $b->field && $b->field->futsal_venue_id === $venue->id;
            })->sum('total_price');
            
            $venueBookingsCount = $bookings->filter(function($b) use ($venue) {
                return $b->field && $b->field->futsal_venue_id === $venue->id;
            })->count();

            $revenuePerVenue[] = [
                'venue' => $venue,
                'bookings_count' => $venueBookingsCount,
                'revenue' => $venueRevenue
            ];
        }

        return view('admin.reports.index', compact(
            'bookings',
            'totalBookings',
            'totalRevenue',
            'waitingConfirmations',
            'revenuePerVenue',
            'startDate',
            'endDate'
        ));
    }
}
