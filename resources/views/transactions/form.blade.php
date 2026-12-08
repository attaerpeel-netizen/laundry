@extends('layouts.app')

@section('title', $title)
@section('section', 'Transaksi')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">OPERASIONAL</p><h1>{{ $title }}</h1><p class="page-description">Total dihitung otomatis dari berat dikali tarif per kilogram.</p></div>
        <a class="button button-secondary" href="{{ route('transaksi.index') }}">Kembali</a>
    </div>
    @if ($customers->isEmpty() || $employees->isEmpty() || $types->isEmpty())
        <div class="flash-message flash-error" role="alert">Lengkapi data pelanggan, karyawan, dan jenis barang sebelum membuat transaksi.</div>
    @endif
    <section class="surface form-card">
        <form method="POST" action="{{ $record->exists ? route('transaksi.update', $record) : route('transaksi.store') }}" class="app-form" data-transaction-form>
            @csrf
            @if ($record->exists) @method('PUT') @endif
            <div class="form-grid">
                <div class="form-field">
                    <label for="Date">Tanggal <span class="required-mark">*</span></label>
                    <input id="Date" type="date" name="Date" value="{{ old('Date', $record->Date?->format('Y-m-d') ?? today()->toDateString()) }}" required>
                    @error('Date')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="form-field">
                    <label for="Id_Pelanggan">Pelanggan <span class="required-mark">*</span></label>
                    <select id="Id_Pelanggan" name="Id_Pelanggan" required><option value="">Pilih pelanggan</option>@foreach ($customers as $customer)<option value="{{ $customer->Id_Pelanggan }}" @selected(old('Id_Pelanggan', $record->Id_Pelanggan) == $customer->Id_Pelanggan)>{{ $customer->Nama_Pelanggan }}</option>@endforeach</select>
                    @error('Id_Pelanggan')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="form-field">
                    <label for="Id_Karyawan">Karyawan <span class="required-mark">*</span></label>
                    <select id="Id_Karyawan" name="Id_Karyawan" required><option value="">Pilih karyawan</option>@foreach ($employees as $employee)<option value="{{ $employee->Id_Karyawan }}" @selected(old('Id_Karyawan', $record->Id_Karyawan) == $employee->Id_Karyawan)>{{ $employee->Nama_Karyawan }}</option>@endforeach</select>
                    @error('Id_Karyawan')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="form-field">
                    <label for="Id_Jenis">Jenis barang <span class="required-mark">*</span></label>
                    <select id="Id_Jenis" name="Id_Jenis" data-type-select required>
                        <option value="">Pilih jenis barang</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->Id_Jenis }}" data-rate="{{ $type->Tarif }}" @selected(old('Id_Jenis', $record->Id_Jenis) == $type->Id_Jenis)>{{ $type->Nama_Barang }} · Rp {{ number_format((float) $type->Tarif, 0, ',', '.') }}/kg</option>
                        @endforeach
                    </select>
                    @error('Id_Jenis')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="form-field">
                    <label for="Berat">Berat (kg) <span class="required-mark">*</span></label>
                    <input id="Berat" type="number" name="Berat" min="0.01" max="999.99" step="0.01" inputmode="decimal" value="{{ old('Berat', $record->Berat) }}" data-weight required>
                    @error('Berat')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="form-field">
                    <label for="Tarif">Tarif per kilogram (Rp) <span class="required-mark">*</span></label>
                    <input id="Tarif" type="number" name="Tarif" min="0" max="99999999.99" step="0.01" inputmode="decimal" value="{{ old('Tarif', $record->Tarif) }}" data-rate required>
                    <small class="field-hint">Tarif disimpan pada transaksi ini sebagai snapshot.</small>
                    @error('Tarif')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="form-field">
                    <label for="Notes">Catatan</label>
                    <textarea id="Notes" name="Notes" rows="3" placeholder="Catatan tambahan untuk pesanan">{{ old('Notes', $record->Notes) }}</textarea>
                    @error('Notes')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="total-preview">
                    <span>Perkiraan total</span>
                    <strong data-total-preview>Rp 0</strong>
                    <small>Nilai akhir disimpan setelah formulir valid.</small>
                </div>
            </div>
            <div class="form-actions"><a class="button button-secondary" href="{{ route('transaksi.index') }}">Batal</a><button class="button button-primary" type="submit" @disabled($customers->isEmpty() || $employees->isEmpty() || $types->isEmpty())>Simpan transaksi</button></div>
        </form>
    </section>
@endsection
