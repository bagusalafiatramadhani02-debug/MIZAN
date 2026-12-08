@extends('layouts.app')

@section('title', 'Daftar Kajian - MIZAN')
@section('header', 'Pendaftaran Kajian')

@section('content')
    <div class="bento-card pendaftaran-card">
        <h2>{{ $kajian->judul }}</h2>
        <div class="kajian-card__info-list">
            <div class="kajian-card__info">
                <i data-lucide="user-round" aria-hidden="true"></i>
                <span>Pemateri: {{ $kajian->pemateri }}</span>
            </div>

            <div class="kajian-card__info">
                <i data-lucide="landmark" aria-hidden="true"></i>
                <span>Tempat: {{ $kajian->tempat->nama_tempat }}</span>
            </div>

            <div class="kajian-card__info">
                <i data-lucide="calendar-days" aria-hidden="true"></i>
                <span>Waktu: {{ $kajian->waktu_mulai->format('d-m-Y H:i') }}</span>
            </div>

            <div class="kajian-card__info">
                <i data-lucide="users-round" aria-hidden="true"></i>
                <span>Sisa kuota: {{ $kajian->kuota_tersedia }}</span>
            </div>
        </div>

        @if ($errors->any())
            <ul style="color: red;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('pendaftaran-kajian.create', $kajian) }}" method="GET">
            <label for="jumlah_peserta">Jumlah peserta</label>
            <input type="number" id="jumlah_peserta" name="jumlah_peserta" min="1"
                max="{{ $kajian->kuota_tersedia }}" value="{{ old('jumlah_peserta', $jumlahPeserta ?: 1) }}" required>
            <button type="submit" class="btn-primary btn-icon">
                <i data-lucide="users-round" aria-hidden="true"></i>
                <span>Tentukan jumlah</span>
            </button>
        </form>

        @if ($jumlahPeserta > 0)
            <form action="{{ route('pendaftaran-kajian.store', $kajian) }}" method="POST">
                @csrf

                @for ($i = 0; $i < $jumlahPeserta; $i++)
                    <div style="margin: 16px 0;">
                        <h3>Peserta {{ $i + 1 }}</h3>

                        <label for="nama_peserta_{{ $i }}">Nama</label>
                        <input type="text" id="nama_peserta_{{ $i }}" name="nama_peserta[]"
                            value="{{ old('nama_peserta.' . $i) }}" maxlength="100" required>

                        <label for="jenis_kelamin_{{ $i }}">Jenis kelamin</label>
                        <select id="jenis_kelamin_{{ $i }}" name="jenis_kelamin[]" required>
                            <option value="">Pilih</option>
                            <option value="Laki-laki" @selected(old('jenis_kelamin.' . $i) === 'Laki-laki')>
                                Laki-laki
                            </option>
                            <option value="Perempuan" @selected(old('jenis_kelamin.' . $i) === 'Perempuan')>
                                Perempuan
                            </option>
                        </select>
                    </div>
                @endfor

                <button type="submit" class="btn-primary btn-icon">
                    <i data-lucide="check" aria-hidden="true"></i>
                    <span>Daftar</span>
                </button>
            </form>
        @endif

        <a href="{{ route('katalog-kajian.index') }}" class="btn-secondary btn-icon">
            <i data-lucide="arrow-left" aria-hidden="true"></i>
            <span>Kembali ke katalog</span>
        </a>
    </div>
@endsection
