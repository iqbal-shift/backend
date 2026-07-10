<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FutsalVenue;
use App\Models\Field;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class FutsalApiController extends Controller
{
    /**
     * Get all futsal venues and their fields
     */
    public function getVenues(Request $request)
    {
        $query = FutsalVenue::with(['fields' => function($q) {
            $q->where('is_active', true);
        }]);

        if ($request->has('search')) {
            $search = $request->query('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
        }

        $venues = $query->get();

        return response()->json([
            'status' => 'success',
            'data' => $venues
        ]);
    }

    /**
     * Get detail of a specific venue
     */
    public function getVenueDetail($id)
    {
        $venue = FutsalVenue::with(['fields' => function($q) {
            $q->where('is_active', true);
        }])->find($id);

        if (!$venue) {
            return response()->json([
                'status' => 'error',
                'message' => 'Venue tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $venue
        ]);
    }

    /**
     * Get slot schedule for a specific field and date
     */
    public function getSchedule(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'field_id' => 'required|exists:fields,id',
            'date' => 'required|date_format:Y-m-d',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $fieldId = $request->input('field_id');
        $date = $request->input('date');

        // Fetch bookings for this field & date that are NOT rejected
        $bookings = Booking::where('field_id', $fieldId)
            ->where('date', $date)
            ->whereIn('status', ['waiting_confirmation', 'accepted', 'completed'])
            ->get();

        // Operasional: 08:00 to 23:00. Slots are per hour: 08.00-09.00, etc.
        $slots = [];
        for ($h = 8; $h < 23; $h++) {
            $slotStart = sprintf('%02d:00', $h);
            $slotEnd = sprintf('%02d:00', $h + 1);
            $slotLabel = "{$slotStart} – {$slotEnd}";

            // Check if slot overlaps with any booking
            // Booking times are in format "H:i:s" or "H:i"
            $isBooked = false;
            foreach ($bookings as $booking) {
                // Remove seconds if present
                $bStart = substr($booking->start_time, 0, 5);
                $bEnd = substr($booking->end_time, 0, 5);

                if ($bStart < $slotEnd && $bEnd > $slotStart) {
                    $isBooked = true;
                    break;
                }
            }

            $slots[] = [
                'start_time' => $slotStart,
                'end_time' => $slotEnd,
                'label' => $slotLabel,
                'status' => $isBooked ? 'Sudah Dibooking' : 'Tersedia',
            ];
        }

        return response()->json([
            'status' => 'success',
            'data' => $slots
        ]);
    }

    /**
     * Submit booking
     */
    public function storeBooking(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'field_id' => 'required|exists:fields,id',
            'customer_name' => 'required|string|min:3|max:100',
            'customer_whatsapp' => 'required|string|min:9|max:20',
            'date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'duration_hours' => 'required|integer|min:1|max:15',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $fieldId = $request->input('field_id');
        $customerName = $request->input('customer_name');
        $customerWhatsapp = $request->input('customer_whatsapp');
        $date = $request->input('date');
        $startTime = $request->input('start_time');
        $durationHours = (int)$request->input('duration_hours');

        // Parse start time and calculate end time
        $startCarbon = Carbon::createFromFormat('Y-m-d H:i', "{$date} {$startTime}");
        $endCarbon = (clone $startCarbon)->addHours($durationHours);
        
        $startTimeStr = $startCarbon->format('H:i');
        $endTimeStr = $endCarbon->format('H:i');

        // Validate operational hours (08:00 - 23:00)
        $startHour = (int)$startCarbon->format('H');
        $endHour = (int)$endCarbon->format('H');
        $endMin = (int)$endCarbon->format('i');

        if ($startHour < 8 || $endHour > 23 || ($endHour === 23 && $endMin > 0)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Booking di luar jam operasional (08:00 - 23:00).'
            ], 422);
        }

        // Prevent double booking using DB transactions and pessimistic locking
        try {
            $booking = DB::transaction(function () use ($fieldId, $date, $startTimeStr, $endTimeStr, $customerName, $customerWhatsapp, $durationHours) {
                // Lock the overlapping booking records
                $overlapping = Booking::where('field_id', $fieldId)
                    ->where('date', $date)
                    ->whereIn('status', ['waiting_confirmation', 'accepted', 'completed'])
                    ->where(function ($query) use ($startTimeStr, $endTimeStr) {
                        $query->where('start_time', '<', $endTimeStr)
                              ->where('end_time', '>', $startTimeStr);
                    })
                    ->lockForUpdate()
                    ->exists();

                if ($overlapping) {
                    throw new \Exception("Maaf, jadwal yang dipilih sudah tidak tersedia.");
                }

                // Generate booking code: BKG-YYYYMMDD-XXX
                $dateStr = str_replace('-', '', $date);
                $i = 1;
                do {
                    $seq = sprintf('%03d', $i);
                    $code = "BKG-{$dateStr}-{$seq}";
                    // Check database for unique code
                    $codeExists = Booking::where('booking_code', $code)->exists();
                    $i++;
                } while ($codeExists);

                // Fetch field to get price
                $field = Field::with('venue')->findOrFail($fieldId);
                $totalPrice = $field->price_per_hour * $durationHours;

                // Create booking record
                return Booking::create([
                    'field_id' => $fieldId,
                    'booking_code' => $code,
                    'customer_name' => $customerName,
                    'customer_whatsapp' => $customerWhatsapp,
                    'date' => $date,
                    'start_time' => $startTimeStr,
                    'end_time' => $endTimeStr,
                    'duration_hours' => $durationHours,
                    'total_price' => $totalPrice,
                    'status' => 'waiting_confirmation',
                ]);
            });

            // Reload relationships
            $booking->load('field.venue');

            return response()->json([
                'status' => 'success',
                'message' => 'Booking berhasil dibuat.',
                'data' => $booking
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Get booking detail by booking code
     */
    public function getBookingDetail($kode_booking)
    {
        $booking = Booking::with('field.venue')->where('booking_code', $kode_booking)->first();

        if (!$booking) {
            return response()->json([
                'status' => 'error',
                'message' => 'Booking tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $booking
        ]);
    }
}
