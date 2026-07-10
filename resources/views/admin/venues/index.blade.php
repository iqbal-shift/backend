@extends('admin.layout')

@section('title', 'Kelola Lapangan')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h2>Kelola Tempat & Lapangan</h2>
            <p>Daftar tempat futsal, lapangan, dan pengaturan harga per jam.</p>
        </div>
        <a href="{{ route('admin.fields.create') }}" class="btn btn-primary">➕ Tambah Lapangan</a>
    </div>

    <div class="venue-grid">
        @foreach($venues as $venue)
            <div class="venue-card-admin">
                @if($venue->image_path)
                    <img src="{{ asset($venue->image_path) }}" alt="{{ $venue->name }}" class="venue-img-admin">
                @else
                    <div class="venue-img-admin" style="display: flex; align-items: center; justify-content: center; background-color: #cbd5e1; color: var(--text-light); font-weight: 600;">
                        Foto Belum Diupload
                    </div>
                @endif

                <div class="venue-body-admin">
                    <div class="venue-title-admin">{{ $venue->name }}</div>
                    <div class="venue-desc-admin">{{ $venue->description ?? 'Tidak ada deskripsi.' }}</div>
                    
                    <div class="venue-meta-admin">
                        <div>📍 <strong>Alamat:</strong> {{ $venue->address ?? '-' }}</div>
                        <div>📞 <strong>WA Admin:</strong> <a href="https://wa.me/{{ $venue->whatsapp_admin }}" target="_blank" style="color: var(--primary-light); text-decoration: none; font-weight: 500;">{{ $venue->whatsapp_admin }}</a></div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <a href="{{ route('admin.venues.edit', $venue->id) }}" class="btn btn-secondary btn-sm" style="width: 100%;">⚙️ Edit Detail Tempat</a>
                    </div>

                    <div class="field-list-admin">
                        <div style="font-weight: 700; font-size: 14px; color: var(--secondary); margin-bottom: 10px;">Daftar Lapangan:</div>
                        @forelse($venue->fields as $field)
                            <div class="field-item-admin">
                                <div>
                                    <span style="font-weight: 600;">{{ $field->name }}</span>
                                    <span class="badge badge-{{ $field->is_active ? 'active' : 'inactive' }}" style="font-size: 10px; padding: 2px 6px; margin-left: 5px;">
                                        {{ $field->is_active ? 'Aktif' : 'Non-aktif' }}
                                    </span>
                                    <div style="font-size: 12px; color: var(--text-light); margin-top: 2px;">
                                        Rp{{ number_format($field->price_per_hour, 0, ',', '.') }} / Jam
                                    </div>
                                </div>
                                <div style="display: flex; gap: 5px;">
                                    <a href="{{ route('admin.fields.edit', $field->id) }}" class="btn btn-secondary btn-sm" style="padding: 4px 8px; font-size: 11px;">Edit</a>
                                    <form action="{{ route('admin.fields.delete', $field->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lapangan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px; font-size: 11px;">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div style="font-size: 12px; color: var(--text-light); font-style: italic; text-align: center; padding: 10px 0;">
                                Belum ada lapangan yang ditambahkan.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
