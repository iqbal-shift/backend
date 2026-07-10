@extends('admin.layout')

@section('title', 'Detail Booking')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h2>Detail Booking</h2>
            <p>Informasi lengkap dan ubah status pemesanan lapangan.</p>
        </div>
        <a href="{{ route('admin.bookings') }}" class="btn btn-secondary">⬅️ Kembali ke Daftar</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px;">
        <!-- Booking Information -->
        <div class="card-section">
            <h3 class="card-section-title">Informasi Pemesanan</h3>
            <table class="table" style="width: 100%;">
                <tbody>
                    <tr>
                        <td style="width: 140px; font-weight: 600; color: var(--text-light); border: none;">Kode Booking</td>
                        <td style="font-weight: 800; color: var(--primary); font-size: 16px; border: none;">{{ $booking->booking_code }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--text-light);">Nama Penyewa</td>
                        <td style="font-weight: 600;">{{ $booking->customer_name }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--text-light);">No WhatsApp</td>
                        <td>
                            <a href="https://wa.me/{{ $booking->customer_whatsapp }}" target="_blank" style="color: var(--primary-light); text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                                {{ $booking->customer_whatsapp }} 🔗
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--text-light);">Tempat Futsal</td>
                        <td style="font-weight: 500;">{{ $booking->field->venue->name }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--text-light);">Lapangan</td>
                        <td style="font-weight: 500;">{{ $booking->field->name }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--text-light);">Tanggal Main</td>
                        <td style="font-weight: 600; color: var(--secondary);">{{ $booking->date->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--text-light);">Jam Main</td>
                        <td style="font-weight: 600; color: var(--secondary);">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--text-light);">Durasi Sewa</td>
                        <td>{{ $booking->duration_hours }} Jam</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--text-light);">Harga per Jam</td>
                        <td>Rp{{ number_format($booking->field->price_per_hour, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--text-light);">Total Harga</td>
                        <td style="font-weight: 800; color: var(--secondary); font-size: 16px;">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--text-light);">Waktu Booking</td>
                        <td>{{ $booking->created_at->format('d/m/Y H:i') }} WIB</td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: var(--text-light);">Status Saat Ini</td>
                        <td>
                            <span class="badge badge-{{ $booking->status }}" style="font-size: 13px; padding: 6px 14px;">
                                {{ str_replace('_', ' ', $booking->status) }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Action Panel -->
        <div class="card-section" style="height: fit-content;">
            <h3 class="card-section-title">Ubah Status Pemesanan</h3>
            
            <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label class="form-label" for="status">Pilih Status Baru</label>
                    <select id="status" name="status" class="form-control form-select" required>
                        <option value="waiting_confirmation" {{ $booking->status == 'waiting_confirmation' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                        <option value="accepted" {{ $booking->status == 'accepted' ? 'selected' : '' }}>Diterima (Konfirmasi Jadwal)</option>
                        <option value="rejected" {{ $booking->status == 'rejected' ? 'selected' : '' }}>Ditolak (Jadwal Tidak Tersedia/Batal)</option>
                        <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Selesai (Sudah Selesai Bermain)</option>
                    </select>
                </div>

                <div style="margin-top: 24px;">
                    <button type="submit" class="btn btn-primary btn-full">Simpan Perubahan Status</button>
                </div>
            </form>
            
            <div style="margin-top: 30px; border-top: 1px solid var(--border); padding-top: 20px;">
                <h4 style="font-size: 14px; font-weight: 700; color: var(--secondary); margin-bottom: 10px;">Hubungi via WhatsApp</h4>
                <p style="font-size: 12px; color: var(--text-light); margin-bottom: 15px; line-height: 1.4;">Hubungi penyewa secara manual untuk konfirmasi pembayaran atau ketersediaan lapangan.</p>
                <a href="https://wa.me/{{ $booking->customer_whatsapp }}?text=Halo%20{{ urlencode($booking->customer_name) }},%20saya%20admin%20lapangan%20futsal%20Bengkalis.%20Terkait%20booking%20Anda%20dengan%20kode%20{{ $booking->booking_code }}..." target="_blank" class="btn btn-secondary btn-full" style="display: inline-flex; align-items: center; gap: 8px;">
                    💬 Kirim Pesan WA
                </a>
            </div>
        </div>
    </div>
@endsection
