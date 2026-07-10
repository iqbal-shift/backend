@extends('admin.layout')

@section('title', 'Laporan Booking')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h2>Laporan Booking Lapangan</h2>
            <p>Analisis transaksi dan pendapatan lapangan futsal Bengkalis.</p>
        </div>
        <button onclick="window.print()" class="btn btn-secondary">🖨️ Cetak Laporan</button>
    </div>

    <!-- Date Range Filter -->
    <div class="card-section" style="padding: 20px; margin-bottom: 24px;">
        <form action="{{ route('admin.laporan') }}" method="GET">
            <div style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
                <div class="form-group" style="margin-bottom: 0; min-width: 200px;">
                    <label class="form-label" for="start_date">Tanggal Mulai</label>
                    <input type="date" id="start_date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
                
                <div class="form-group" style="margin-bottom: 0; min-width: 200px;">
                    <label class="form-label" for="end_date">Tanggal Selesai</label>
                    <input type="date" id="end_date" name="end_date" class="form-control" value="{{ $endDate }}">
                </div>

                <div>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">Filter Laporan</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Summary Stats -->
    <div class="stats-grid" style="margin-bottom: 30px;">
        <div class="stat-card">
            <div>
                <div class="stat-title">Jumlah Booking</div>
                <div class="stat-value">{{ $totalBookings }}</div>
            </div>
            <span class="stat-badge" style="background-color: #f1f5f9; color: #475569;">Periode terpilih</span>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-title">Total Pendapatan</div>
                <div class="stat-value">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>
            <span class="stat-badge" style="background-color: #d1fae5; color: #047857;">Booking Diterima / Selesai</span>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-title">Menunggu Konfirmasi</div>
                <div class="stat-value">{{ $waitingConfirmations }}</div>
            </div>
            <span class="stat-badge" style="background-color: #fef3c7; color: #b45309;">Perlu konfirmasi</span>
        </div>
    </div>

    <!-- Venue Breakdown -->
    <div class="card-section" style="margin-bottom: 30px;">
        <div class="card-section-title">
            <span>Rincian Pendapatan per Tempat Futsal</span>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tempat Futsal</th>
                        <th>Alamat</th>
                        <th>Jumlah Transaksi</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($revenuePerVenue as $row)
                        <tr>
                            <td style="font-weight: 700; color: var(--secondary);">{{ $row['venue']->name }}</td>
                            <td>{{ $row['venue']->address ?? '-' }}</td>
                            <td>{{ $row['bookings_count'] }} Booking</td>
                            <td style="font-weight: 700; color: var(--success);">Rp{{ number_format($row['revenue'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bookings list in Period -->
    <div class="card-section">
        <div class="card-section-title">
            <span>Daftar Booking Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} – {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</span>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Durasi</th>
                        <th>Pendapatan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td style="font-weight: 700; color: var(--primary);">{{ $booking->booking_code }}</td>
                            <td>{{ $booking->customer_name }}</td>
                            <td>{{ $booking->field->venue->name }} ({{ $booking->field->name }})</td>
                            <td>{{ $booking->date->format('d/m/Y') }}</td>
                            <td>{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</td>
                            <td>{{ $booking->duration_hours }} Jam</td>
                            <td style="font-weight: 600;">
                                @if(in_array($booking->status, ['accepted', 'completed']))
                                    Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                                @else
                                    Rp0 <small style="color: var(--text-light); font-weight: normal;">(Status: {{ $booking->status }})</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $booking->status }}">
                                    {{ str_replace('_', ' ', $booking->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: var(--text-light); padding: 40px 0;">
                                Tidak ada data booking pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
