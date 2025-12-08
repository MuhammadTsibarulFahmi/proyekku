@csrf

<div class="mb-3">
    <label for="nama_alat" class="form-label">Nama Alat</label>
    <input type="text" name="nama_alat" id="nama_alat"
           class="form-control @error('nama_alat') is-invalid @enderror"
           value="{{ old('nama_alat', $alatkesehatan->nama_alat ?? '') }}">
    @error('nama_alat')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="kategori" class="form-label">Kategori</label>
    <input type="text" name="kategori" id="kategori"
           class="form-control @error('kategori') is-invalid @enderror"
           value="{{ old('kategori', $alatkesehatan->kategori ?? '') }}">
    @error('kategori')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="jumlah" class="form-label">Jumlah</label>
    <input type="number" name="jumlah" id="jumlah" min="0"
           class="form-control @error('jumlah') is-invalid @enderror"
           value="{{ old('jumlah', $alatkesehatan->jumlah ?? '') }}">
    @error('jumlah')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="kondisi" class="form-label">Kondisi</label>
    <select name="kondisi" id="kondisi"
            class="form-control @error('kondisi') is-invalid @enderror">
        <option value="">-- Pilih Kondisi --</option>
        <option value="Baik" {{ old('kondisi', $alatkesehatan->kondisi ?? '') == "Baik" ? 'selected' : '' }}>Baik</option>
        <option value="Rusak Ringan" {{ old('kondisi', $alatkesehatan->kondisi ?? '') == "Rusak Ringan" ? 'selected' : '' }}>Rusak Ringan</option>
        <option value="Rusak Berat" {{ old('kondisi', $alatkesehatan->kondisi ?? '') == "Rusak Berat" ? 'selected' : '' }}>Rusak Berat</option>
        <option value="Perlu Perawatan" {{ old('kondisi', $alatkesehatan->kondisi ?? '') == "Perlu Perawatan" ? 'selected' : '' }}>Perlu Perawatan</option>
    </select>
    @error('kondisi')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="serial_number" class="form-label">Serial Number</label>
    <input type="text" name="serial_number" id="serial_number"
           class="form-control @error('serial_number') is-invalid @enderror"
           value="{{ old('serial_number', $alatkesehatan->serial_number ?? '') }}">
    @error('serial_number')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="tahun_produksi" class="form-label">Tahun Produksi</label>
    <input type="number" name="tahun_produksi" id="tahun_produksi" min="1900" max="{{ date('Y') }}"
           class="form-control @error('tahun_produksi') is-invalid @enderror"
           value="{{ old('tahun_produksi', $alatkesehatan->tahun_produksi ?? '') }}">
    @error('tahun_produksi')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="merek" class="form-label">Merek</label>
    <input type="text" name="merek" id="merek"
           class="form-control @error('merek') is-invalid @enderror"
           value="{{ old('merek', $alatkesehatan->merek ?? '') }}">
    @error('merek')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
