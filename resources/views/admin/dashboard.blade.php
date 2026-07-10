@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h2>Dashboard</h2>
            <p>Ikhtisar performa dan booking terbaru lapangan futsal Bengkalis.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div>
                <div class="stat-title">Booking Hari Ini</div>
                <div class="stat-value">{{ $bookingsToday }}</div>
            </div>
            <span class="stat-badge" style="background-color: #e0f2fe; color: #0369a1;">Hari ini</span>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-title">Total Booking</div>
                <div class="stat-value">{{ $totalBookings }}</div>
            </div>
            <span class="stat-badge" style="background-color: #f1f5f9; color: #475569;">Keseluruhan</span>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-title">Total Pendapatan</div>
                <div class="stat-value">Rp{{ number_format($revenue, 0, ',', '.') }}</div>
            </div>
            <span class="stat-badge" style="background-color: #d1fae5; color: #047857;">Diterima & Selesai</span>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-title">Menunggu Konfirmasi</div>
                <div class="stat-value">{{ $waitingConfirmations }}</div>
            </div>
            <span class="stat-badge" style="background-color: #fef3c7; color: #b45309;">Perlu Diproses</span>
        </div>
    </div>

    <!-- Favorite Venue Card -->
    <div class="card-section" style="margin-bottom: 30px;">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <h4 style="font-size: 14px; text-transform: uppercase; font-weight: 600; color: var(--text-light); letter-spacing: 0.5px; margin-bottom: 6px;">Lapangan Terfavorit</h4>
                <h3 style="font-size: 22px; font-weight: 700; color: var(--secondary);">{{ $favoriteVenue }}</h3>
            </div>
            <div style="font-size: 36px;">🏆</div>
        </div>
    </div>

    <!-- Recent Bookings Table -->
    <div class="card-section">
        <div class="card-section-title">
            <span>Booking Terbaru</span>
            <a href="{{ route('admin.bookings') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pelanggan</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBookings as $booking)
                        <tr>
                            <td style="font-weight: 700; color: var(--primary);">{{ $booking->booking_code }}</td>
                            <td>
                                <div style="font-weight: 600;">{{ $booking->customer_name }}</div>
                                <div style="font-size: 12px; color: var(--text-light);">{{ $booking->customer_whatsapp }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 500;">{{ $booking->field->venue->name }}</div>
                                <div style="font-size: 12px; color: var(--text-light);">{{ $booking->field->name }}</div>
                            </td>
                            <td>{{ $booking->date->format('d/m/Y') }}</td>
                            <td>{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration_hours }} Jam)</td>
                            <td style="font-weight: 600;">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge badge-{{ $booking->status }}">
                                    {{ str_replace('_', ' ', $booking->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-secondary btn-sm">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: var(--text-light); padding: 30px;">
                                Belum ada data booking terbaru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
