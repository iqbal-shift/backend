@extends('admin.layout')

@section('title', 'Kelola Booking')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h2>Kelola Data Booking</h2>
            <p>Daftar seluruh transaksi sewa lapangan futsal Bengkalis.</p>
        </div>
    </div>

    <!-- Filter Panel -->
    <div class="card-section" style="padding: 20px; margin-bottom: 24px;">
        <form action="{{ route('admin.bookings') }}" method="GET">
            <div class="filter-panel">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="search" style="font-size: 12px; margin-bottom: 4px;">Cari Pelanggan / Kode</label>
                    <input type="text" id="search" name="search" class="form-control" placeholder="Nama, No WA, Kode..." value="{{ request('search') }}" style="padding: 10px 14px;">
                </div>
                
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="venue_id" style="font-size: 12px; margin-bottom: 4px;">Tempat Futsal</label>
                    <select id="venue_id" name="venue_id" class="form-control form-select" style="padding: 10px 14px;">
                        <option value="">Semua Tempat</option>
                        @foreach($venues as $v)
                            <option value="{{ $v->id }}" {{ request('venue_id') == $v->id ? 'selected' : '' }}>{{ $v->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="status" style="font-size: 12px; margin-bottom: 4px;">Status</label>
                    <select id="status" name="status" class="form-control form-select" style="padding: 10px 14px;">
                        <option value="">Semua Status</option>
                        <option value="waiting_confirmation" {{ request('status') == 'waiting_confirmation' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Diterima</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="date" style="font-size: 12px; margin-bottom: 4px;">Tanggal Booking</label>
                    <input type="date" id="date" name="date" class="form-control" value="{{ request('date') }}" style="padding: 10px 14px;">
                </div>

                <div style="display: flex; gap: 8px;">
                    <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">Cari</button>
                    @if(request()->anyFilled(['search', 'venue_id', 'status', 'date']))
                        <a href="{{ route('admin.bookings') }}" class="btn btn-secondary" style="padding: 10px 20px;">Reset</a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Bookings Table -->
    <div class="card-section">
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
                    @forelse($bookings as $booking)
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
                            <td colspan="8" style="text-align: center; color: var(--text-light); padding: 40px 0;">
                                Tidak ditemukan data booking yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination links -->
        @if($bookings->hasPages())
            <div style="margin-top: 20px; display: flex; justify-content: center; gap: 5px;">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
@endsection
