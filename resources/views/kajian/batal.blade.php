@extends('layouts.app')

@section('title', 'Batalkan Kajian - MIZAN')
@section('header', 'Batalkan Kajian')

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
        <h2 class="bento-title">{{ $kajian->judul }}</h2>
        <p class="sub" style="margin-bottom: 18px;">
            Pemateri: {{ $kajian->pemateri }} &middot; {{ $kajian->waktu_mulai?->format('d M Y, H:i') }}
        </p>

        <form action="{{ route('kajian.batal', $kajian->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan kajian ini?')">
            @csrf

            <div class="group">
                <label for="alasan">Alasan Pembatalan</label>
                <textarea
                    name="alasan"
                    id="alasan"
                    rows="4"
                    placeholder="Tuliskan alasan pembatalan kajian..."
                    required
                    minlength="5"
                >{{ old('alasan') }}</textarea>
                @error('alasan') <div class="err">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('kajian.index') }}" class="btn-batal">Kembali</a>
                <button type="submit" class="btn-logout" style="width:auto; padding:10px 18px;">
                    Konfirmasi Batalkan Kajian
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
