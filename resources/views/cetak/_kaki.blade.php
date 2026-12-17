{{-- Keterangan pencetak di bagian akhir PDF. Butuh variabel $pencetak dan $waktuCetak --}}
<div class="kaki">
    Dicetak oleh {{ $pencetak }} pada {{ $waktuCetak->translatedFormat('d F Y, H:i') }} WIB
</div>
