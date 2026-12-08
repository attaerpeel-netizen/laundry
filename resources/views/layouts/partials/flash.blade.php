@if (session('success'))
    <div class="flash-message flash-success" role="status">
        <span>{{ session('success') }}</span>
        <button type="button" aria-label="Tutup notifikasi" data-dismiss>×</button>
    </div>
@endif
@if (session('error'))
    <div class="flash-message flash-error" role="alert">
        <span>{{ session('error') }}</span>
        <button type="button" aria-label="Tutup notifikasi" data-dismiss>×</button>
    </div>
@endif
@if ($errors->any())
    <div class="flash-message flash-error" role="alert">
        <span>Periksa kembali formulir. Ada data yang belum sesuai.</span>
        <button type="button" aria-label="Tutup notifikasi" data-dismiss>×</button>
    </div>
@endif
