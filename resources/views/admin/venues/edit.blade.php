@extends('admin.layout')

@section('title', 'Edit Tempat Futsal')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h2>Edit Tempat Futsal</h2>
            <p>Perbarui profil, alamat, nomor WhatsApp admin, atau upload foto baru.</p>
        </div>
        <a href="{{ route('admin.venues') }}" class="btn btn-secondary">⬅️ Kembali</a>
    </div>

    <div class="card-section" style="max-width: 700px;">
        <form action="{{ route('admin.venues.update', $venue->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label class="form-label" for="name">Nama Tempat Futsal</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $venue->name) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control">{{ old('description', $venue->description) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Alamat</label>
                <input type="text" id="address" name="address" class="form-control" value="{{ old('address', $venue->address) }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="whatsapp_admin">WhatsApp Admin (format: 628xxx)</label>
                <input type="text" id="whatsapp_admin" name="whatsapp_admin" class="form-control" value="{{ old('whatsapp_admin', $venue->whatsapp_admin) }}" placeholder="628xxxxxxxxxx" required>
                <small style="color: var(--text-light); font-size: 11px; margin-top: 4px; display: block;">Gunakan format kode negara, contoh: 6281234567890 (tanpa spasi atau tanda +).</small>
            </div>

            <div class="form-group">
                <label class="form-label" for="image">Foto Tempat Futsal</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                @if($venue->image_path)
                    <div>
                        <div style="font-size: 12px; margin-top: 10px; font-weight: 600;">Foto saat ini:</div>
                        <img src="{{ asset($venue->image_path) }}" alt="{{ $venue->name }}" class="img-preview">
                    </div>
                @endif
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.venues') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
