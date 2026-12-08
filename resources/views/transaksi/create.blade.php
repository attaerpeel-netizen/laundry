@extends('layouts.app')
@section('title', 'Tambah Transaksi')

@section('content')
<div class="max-w-4xl mx-auto glass-panel rounded-2xl p-8 shadow-2xl border border-white/10">
    <h3 class="text-xl font-bold text-white mb-6 border-b border-white/10 pb-4">Input Detail Transaksi</h3>
    
    <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Sesuai SQL: Date (tipe date) -->
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Tanggal Transaksi</label>
                <input type="date" name="Date" value="{{ date('Y-m-d') }}" required class="w-full bg-slate-900/50 border border-white/10 rounded-lg px-4 py-2.5 text-slate-200 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all">
            </div>

            <!-- Sesuai SQL: Id_Karyawan (tipe int) -->
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Kasir / Karyawan</label>
                <select name="Id_Karyawan" required class="w-full bg-slate-900/50 border border-white/10 rounded-lg px-4 py-2.5 text-slate-200 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                    <option value="">-- Pilih Karyawan --</option>
                    @foreach($karyawan as $k)
                        <option value="{{ $k->Id_Karyawan }}">{{ $k->Nama_Karyawan }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Sesuai SQL: Id_Pelanggan (tipe int) -->
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Pelanggan</label>
                <select name="Id_Pelanggan" required class="w-full bg-slate-900/50 border border-white/10 rounded-lg px-4 py-2.5 text-slate-200 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->Id_Pelanggan }}">{{ $p->Nama_Pelanggan }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Sesuai SQL: Id_Jenis (tipe int) -->
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Jenis Barang / Layanan</label>
                <select id="jenis_barang" name="Id_Jenis" required onchange="hitungTotal()" class="w-full bg-slate-900/50 border border-white/10 rounded-lg px-4 py-2.5 text-slate-200 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                    <option value="" data-tarif="0">-- Pilih Layanan --</option>
                    @foreach($jenis_barang as $jb)
                        <option value="{{ $jb->Id_Jenis }}" data-tarif="{{ $jb->Tarif }}">
                            {{ $jb->Nama_Barang }} (Rp {{ number_format($jb->Tarif, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Sesuai SQL: Berat (tipe decimal 5,2) -->
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Berat (Kg)</label>
                <input type="number" id="berat" name="Berat" step="0.1" required oninput="hitungTotal()" class="w-full bg-slate-900/50 border border-white/10 rounded-lg px-4 py-2.5 text-slate-200 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all" placeholder="0.0">
            </div>

            <!-- Total Harga (Readonly untuk UI) -->
            <div>
                <label class="block text-sm font-medium text-slate-400 mb-2">Total Biaya</label>
                <div class="relative">
                    <span class="absolute left-4 top-2.5 text-slate-400 font-medium">Rp</span>
                    <input type="text" id="total_display" readonly class="w-full bg-cyan-950/30 border border-cyan-500/30 rounded-lg pl-12 pr-4 py-2.5 text-cyan-400 font-bold focus:outline-none cursor-not-allowed" placeholder="0">
                </div>
                
                <!-- Sesuai SQL: Total & Tarif (tipe decimal 10,2) -->
                <!-- Input ini yang dikirim ke database Laravel -->
                <input type="hidden" id="total_real" name="Total">
                <input type="hidden" id="tarif_real" name="Tarif">
            </div>
        </div>

        <!-- Sesuai SQL: Notes (tipe text, boleh kosong) -->
        <div class="mt-2">
            <label class="block text-sm font-medium text-slate-400 mb-2">Catatan Tambahan (Notes)</label>
            <textarea name="Notes" rows="3" class="w-full bg-slate-900/50 border border-white/10 rounded-lg px-4 py-2.5 text-slate-200 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all" placeholder="Contoh: Luntur, Jangan disetrika panas, dll..."></textarea>
        </div>

        <div class="mt-8 pt-6 border-t border-white/10 flex justify-end gap-4">
            <button type="reset" class="px-5 py-2.5 rounded-lg border border-white/10 text-slate-300 hover:bg-white/5 transition-colors">Reset</button>
            <button type="submit" class="px-6 py-2.5 rounded-lg bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold shadow-[0_0_15px_rgba(6,182,212,0.4)] transition-all">
                Simpan Transaksi
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function hitungTotal() {
    const selectLayanan = document.getElementById('jenis_barang');
    const optionTerpilih = selectLayanan.options[selectLayanan.selectedIndex];
    
    // Ambil tarif dari data atribut
    const tarif = parseFloat(optionTerpilih.getAttribute('data-tarif')) || 0;
    const berat = parseFloat(document.getElementById('berat').value) || 0;
    
    // Kalkulasi
    const total = tarif * berat;
    
    // Tampilkan ke user (format ribuan)
    document.getElementById('total_display').value = new Intl.NumberFormat('id-ID').format(total);
    
    // Masukkan ke input hidden untuk dikirim ke Controller dan di-insert ke SQL
    document.getElementById('total_real').value = total;
    document.getElementById('tarif_real').value = tarif; 
}
</script>
@endpush