<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use App\Models\FutsalVenue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        $today = Carbon::today()->format('Y-m-d');

        // Statistics
        $bookingsToday = Booking::where('date', $today)->count();
        $totalBookings = Booking::count();
        $revenue = Booking::whereIn('status', ['accepted', 'completed'])->sum('total_price');
        $waitingConfirmations = Booking::where('status', 'waiting_confirmation')->count();

        // Favorite Field
        $favFieldStat = Booking::select('field_id', DB::raw('count(*) as count'))
            ->whereIn('status', ['accepted', 'completed'])
            ->groupBy('field_id')
            ->orderBy('count', 'desc')
            ->first();

        $favoriteVenue = '-';
        if ($favFieldStat) {
            $field = Field::with('venue')->find($favFieldStat->field_id);
            if ($field) {
                $favoriteVenue = "{$field->venue->name} ({$field->name})";
            }
        }

        // Recent bookings
        $recentBookings = Booking::with('field.venue')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'bookingsToday',
            'totalBookings',
            'revenue',
            'waitingConfirmations',
            'favoriteVenue',
            'recentBookings'
        ));
    }
}
