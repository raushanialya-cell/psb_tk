
@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Nama Ayah
        </label>
        <input type="text"
               name="nama_ayah"
               class="form-control"
               value="{{ old('nama_ayah', $orang_tua->nama_ayah ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Nama Ibu
        </label>
        <input type="text"
               name="nama_ibu"
               class="form-control"
               value="{{ old('nama_ibu', $orang_tua->nama_ibu ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Nama Wali
        </label>
        <input type="text"
               name="nama_wali"
               class="form-control"
               value="{{ old('nama_wali', $orang_tua->nama_wali ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Pekerjaan
        </label>
        <input type="text"
               name="pekerjaan"
               class="form-control"
               value="{{ old('pekerjaan', $orang_tua->pekerjaan ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Nomor HP *
        </label>
        <input type="tel"
               name="no_hp"
               maxlength="20"
               class="form-control"
               value="{{ old('no_hp', $orang_tua->no_hp ?? '') }}"
               required>
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">
            Alamat *
        </label>
        <textarea name="alamat"
                  class="form-control"
                  rows="4"
                  required>{{ old('alamat', $orang_tua->alamat ?? '') }}</textarea>
    </div>

</div>

<small class="text-secondary d-block mt-3">
    Minimal salah satu nama ayah, ibu, atau wali harus diisi.
</small>

<div class="mt-4 d-flex gap-2">

    <button type="submit" class="btn btn-purple">
        <i class="bi bi-save me-1"></i>
        Simpan
    </button>

    <a href="{{ route('orang-tua.index') }}"
       class="btn btn-outline-secondary">
        Kembali
    </a>

</div>
