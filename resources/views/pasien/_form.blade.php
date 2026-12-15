<div class="mb-3">
    <label for="medical_record_number" class="form-label">Nomor Rekam Medis</label>
    <input id="medical_record_number" type="text"
        name="medical_record_number" maxlength="255"
        class="form-control @error('medical_record_number') is-invalid @enderror"
        value="{{ old('medical_record_number', $pasien->medical_record_number ?? '') }}"
        required>
    @error('medical_record_number')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="name" class="form-label">Nama Pasien</label>
    <input id="name" type="text" name="name" maxlength="255"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $pasien->name ?? '') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="gender" class="form-label">Jenis Kelamin</label>
    <select id="gender" name="gender"
        class="form-select @error('gender') is-invalid @enderror" required>
        <option value="">Pilih jenis kelamin</option>
        <option value="L" @selected(old('gender', $pasien->gender ?? '') === 'L')>Laki-laki</option>
        <option value="P" @selected(old('gender', $pasien->gender ?? '') === 'P')>Perempuan</option>
    </select>
    @error('gender')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="birth_date" class="form-label">Tanggal Lahir</label>
    <input id="birth_date" type="date" name="birth_date"
        class="form-control @error('birth_date') is-invalid @enderror"
        value="{{ old('birth_date', isset($pasien) && $pasien->birth_date ? $pasien->birth_date->format('Y-m-d') : '') }}"
        max="{{ now()->toDateString() }}" required>
    @error('birth_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="address" class="form-label">Alamat (opsional)</label>
    <textarea id="address" name="address" rows="3"
        class="form-control @error('address') is-invalid @enderror">{{ old('address', $pasien->address ?? '') }}</textarea>
    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">Telepon (opsional)</label>
    <input id="phone" type="text" name="phone" maxlength="20"
        class="form-control @error('phone') is-invalid @enderror"
        value="{{ old('phone', $pasien->phone ?? '') }}">
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="photo" class="form-label">Foto Pasien (opsional)</label>

    @if (isset($pasien) && $pasien->photo)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $pasien->photo) }}"
                alt="Foto pasien saat ini"
                style="width:120px;height:120px;object-fit:cover;"
                class="rounded border">
            <div class="form-text">Foto saat ini. Upload foto baru untuk menggantinya.</div>
        </div>
    @endif

    <input id="photo" type="file" name="photo"
        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
        class="form-control @error('photo') is-invalid @enderror">
    <div class="form-text">Format JPG, JPEG, atau PNG. Maksimal 2 MB.</div>
    @error('photo')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
