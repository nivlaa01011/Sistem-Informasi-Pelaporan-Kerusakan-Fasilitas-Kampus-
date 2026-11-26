{{-- Form laporan yang dipakai untuk membuat dan mengedit. Butuh $laporan dan $daftarFasilitas --}}
<div class="mb-3">
    <label for="id_fasilitas" class="form-label">Fasilitas yang rusak <span class="text-danger">*</span></label>
    <select name="id_fasilitas" id="id_fasilitas" class="form-select @error('id_fasilitas') is-invalid @enderror">
        <option value="">-- Pilih fasilitas --</option>
        @foreach ($daftarFasilitas as $f)
            <option value="{{ $f->id_fasilitas }}" @selected(old('id_fasilitas', $laporan->id_fasilitas) == $f->id_fasilitas)>
                {{ $f->nama_fasilitas }} ({{ $f->kode_fasilitas }}) - {{ $f->lokasi->nama_lengkap }}
            </option>
        @endforeach
    </select>
    @error('id_fasilitas')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="deskripsi_kerusakan" class="form-label">Deskripsi kerusakan <span class="text-danger">*</span></label>
    <textarea name="deskripsi_kerusakan" id="deskripsi_kerusakan" rows="4"
              class="form-control @error('deskripsi_kerusakan') is-invalid @enderror"
              placeholder="Contoh: AC tidak dingin dan menetes air">{{ old('deskripsi_kerusakan', $laporan->deskripsi_kerusakan) }}</textarea>
    @error('deskripsi_kerusakan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="detail_lokasi" class="form-label">Detail lokasi</label>
    <input type="text" name="detail_lokasi" id="detail_lokasi" value="{{ old('detail_lokasi', $laporan->detail_lokasi) }}"
           class="form-control @error('detail_lokasi') is-invalid @enderror" placeholder="Contoh: Pojok kiri belakang ruangan">
    @error('detail_lokasi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="foto" class="form-label">Foto kerusakan (opsional)</label>
    <input type="file" name="foto" id="foto" accept=".jpg,.jpeg,.png"
           class="form-control @error('foto') is-invalid @enderror">
    <div class="form-text">Format JPG atau PNG, maksimal 2 MB.</div>
    @error('foto')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if ($laporan->exists && $laporan->lampiran->isNotEmpty())
        <div class="mt-2">
            <div class="small text-muted">Foto saat ini (akan diganti jika Anda memilih foto baru):</div>
            <img src="{{ asset('storage/'.$laporan->lampiran->first()->url_file) }}" alt="Foto saat ini" class="foto-bukti" style="max-height:160px">
        </div>
    @endif
</div>
