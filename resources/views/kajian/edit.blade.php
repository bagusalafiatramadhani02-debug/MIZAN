@extends('layouts.app')

@section('title', 'Edit Kajian - MIZAN')
@section('header', 'Edit Kajian')

@section('content')
<div class="kajian-page">
    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-pad">
        <form action="{{ route('kajian.update', $kajian->id) }}" method="POST">
            @csrf

            <div class="group">
                <label for="judul">Judul Kajian</label>
                <input type="text" name="judul" id="judul" value="{{ old('judul', $kajian->judul) }}" maxlength="200" required>
                @error('judul') <div class="err">{{ $message }}</div> @enderror
            </div>

            <div class="group">
                <label for="pemateri">Pemateri / Ustadz</label>
                <input type="text" name="pemateri" id="pemateri" value="{{ old('pemateri', $kajian->pemateri) }}" maxlength="150" required>
                @error('pemateri') <div class="err">{{ $message }}</div> @enderror
            </div>

            <div class="group">
                <label for="tempat_id">Lokasi / Masjid</label>
                <select name="tempat_id" id="tempat_id" required>
                    <option value="">-- Pilih Tempat --</option>
                    @foreach ($tempats as $tempat)
                        <option value="{{ $tempat->id }}" {{ old('tempat_id', $kajian->tempat_id) == $tempat->id ? 'selected' : '' }}>
                            {{ $tempat->nama_tempat }}
                        </option>
                    @endforeach
                </select>
                @error('tempat_id') <div class="err">{{ $message }}</div> @enderror
            </div>

            <div class="group">
                <label for="waktu_mulai">Waktu Mulai</label>
                <input type="datetime-local" name="waktu_mulai" id="waktu_mulai" value="{{ old('waktu_mulai', $kajian->waktu_mulai?->format('Y-m-d\TH:i')) }}" required>
                @error('waktu_mulai') <div class="err">{{ $message }}</div> @enderror
            </div>

            <div class="group">
                <label for="kuota_total">Kuota Total</label>
                <input type="number" name="kuota_total" id="kuota_total" value="{{ old('kuota_total', $kajian->kuota_total) }}" min="1" required>
                @error('kuota_total') <div class="err">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('kajian.index') }}" class="btn-batal">Batal</a>
                <button type="submit" class="btn-olive">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
