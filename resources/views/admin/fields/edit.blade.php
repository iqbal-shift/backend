@extends('admin.layout')

@section('title', 'Edit Lapangan')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h2>Edit Lapangan</h2>
            <p>Perbarui detail lapangan futsal, harga per jam, dan status keaktifan.</p>
        </div>
        <a href="{{ route('admin.venues') }}" class="btn btn-secondary">⬅️ Kembali</a>
    </div>

    <div class="card-section" style="max-width: 600px;">
        <form action="{{ route('admin.fields.update', $field->id) }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label" for="futsal_venue_id">Tempat Futsal</label>
                <select id="futsal_venue_id" name="futsal_venue_id" class="form-control form-select" required>
                    @foreach($venues as $venue)
                        <option value="{{ $venue->id }}" {{ old('futsal_venue_id', $field->futsal_venue_id) == $venue->id ? 'selected' : '' }}>{{ $venue->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="name">Nama Lapangan</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $field->name) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="price_per_hour">Harga per Jam (Rp)</label>
                <input type="number" id="price_per_hour" name="price_per_hour" class="form-control" value="{{ old('price_per_hour', (int)$field->price_per_hour) }}" min="0" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="is_active">Status Aktif</label>
                <select id="is_active" name="is_active" class="form-control form-select" required>
                    <option value="1" {{ old('is_active', $field->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Aktif (Dapat Dibooking)</option>
                    <option value="0" {{ old('is_active', $field->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Non-aktif (Ditutup Sementara)</option>
                </select>
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.venues') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
