@extends('admin.layout')

@section('title', 'Kalender Booking')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h2>Kalender Jadwal Booking</h2>
            <p>Visualisasi ketersediaan seluruh lapangan futsal hari ini.</p>
        </div>
    </div>

    <!-- Date selector -->
    <div class="card-section" style="padding: 20px; margin-bottom: 24px; max-width: 400px;">
        <form action="{{ route('admin.calendar') }}" method="GET" id="calendarForm">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="date">Pilih Tanggal Kalender</label>
                <div style="display: flex; gap: 10px;">
                    <input type="date" id="date" name="date" class="form-control" value="{{ $selectedDate }}" onchange="document.getElementById('calendarForm').submit();">
                    <button type="submit" class="btn btn-primary" style="display: none;">Lihat</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Calendar Table -->
    <div class="card-section">
        <div class="card-section-title">
            <span>Jadwal Lapangan Tanggal: {{ \Carbon\Carbon::parse($selectedDate)->format('d F Y') }}</span>
        </div>
        <div class="table-responsive">
            <table class="calendar-table">
                <thead>
                    <tr>
                        <th class="calendar-time-cell">Waktu Slot</th>
                        @foreach($fields as $field)
                            <th>
                                <div style="font-size: 14px; font-weight: 800;">{{ $field->venue->name }}</div>
                                <div style="font-size: 12px; font-weight: 500; color: var(--text-light); margin-top: 4px;">{{ $field->name }}</div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($timetable as $slot)
                        <tr>
                            <td class="calendar-time-cell">{{ $slot['time'] }}</td>
                            @foreach($fields as $field)
                                @php
                                    $booking = $slot['fields'][$field->id] ?? null;
                                @endphp
                                @if($booking)
                                    <td class="calendar-slot-booked">
                                        <div class="calendar-slot-title">
                                            <a href="{{ route('admin.bookings.show', $booking->id) }}" style="color: #991b1b; text-decoration: none; font-weight: 700;">
                                                👤 {{ $booking->customer_name }}
                                            </a>
                                        </div>
                                        <div class="calendar-slot-meta">
                                            <span>📱 {{ $booking->customer_whatsapp }}</span>
                                        </div>
                                        <div style="margin-top: 4px;">
                                            <span class="badge badge-{{ $booking->status }}" style="font-size: 10px; padding: 2px 6px;">
                                                {{ str_replace('_', ' ', $booking->status) }}
                                            </span>
                                        </div>
                                    </td>
                                @else
                                    <td class="calendar-slot-empty">
                                        Tersedia
                                    </td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
