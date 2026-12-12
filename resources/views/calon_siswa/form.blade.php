
@if($errors->any())

    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>

@endif

@if($orangTua->isEmpty())

    <div class="alert alert-warning">
        Belum ada data orang tua/wali.

        <a href="{{ route('orang-tua.create') }}">
            Tambahkan data orang tua terlebih dahulu.
        </a>
    </div>

@endif

<div class="row g-3">

    <div class="col-12">

        <label class="form-label fw-semibold">
            Orang Tua/Wali *
        </label>

        <select name="orang_tua_id"
                class="form-select"
                required>

            <option value="">-- Pilih Orang Tua/Wali --</option>

            @foreach($orangTua as $ortu)

                <option value="{{ $ortu->id }}"
                    {{ old('orang_tua_id', $calon_siswa->orang_tua_id ?? '') == $ortu->id
                        ? 'selected' : '' }}>

                    {{ $ortu->nama_ayah ?? '-' }}
                    /
                    {{ $ortu->nama_ibu ?? '-' }}

                    @if($ortu->nama_wali)
                        - Wali: {{ $ortu->nama_wali }}
                    @endif

                </option>

            @endforeach

        </select>

    </div>

    <div class="col-md-6">

        <label class="form-label fw-semibold">
            Nama Lengkap *
        </label>

        <input type="text"
               name="nama_lengkap"
               class="form-control"
               value="{{ old('nama_lengkap', $calon_siswa->nama_lengkap ?? '') }}"
               required>

    </div>

    <div class="col-md-6">

        <label class="form-label fw-semibold">
            Nama Panggilan
        </label>

        <input type="text"
               name="nama_panggilan"
               class="form-control"
               value="{{ old('nama_panggilan', $calon_siswa->nama_panggilan ?? '') }}">

    </div>

    <div class="col-md-6">

        <label class="form-label fw-semibold">
            Tempat Lahir *
        </label>

        <input type="text"
               name="tempat_lahir"
               class="form-control"
               value="{{ old('tempat_lahir', $calon_siswa->tempat_lahir ?? '') }}"
               required>

    </div>

    <div class="col-md-6">

        <label class="form-label fw-semibold">
            Tanggal Lahir *
        </label>

        <input type="date"
               name="tanggal_lahir"
               class="form-control"
               max="{{ date('Y-m-d') }}"
               value="{{ old('tanggal_lahir', isset($calon_siswa) ? $calon_siswa->tanggal_lahir->format('Y-m-d') : '') }}"
               required>

    </div>

    <div class="col-md-6">

        <label class="form-label fw-semibold">
            Jenis Kelamin *
        </label>

        <select name="jenis_kelamin"
                class="form-select"
                required>

            <option value="">-- Pilih Jenis Kelamin --</option>

            <option value="L"
                {{ old('jenis_kelamin', $calon_siswa->jenis_kelamin ?? '') == 'L'
                    ? 'selected' : '' }}>
                Laki-laki
            </option>

            <option value="P"
                {{ old('jenis_kelamin', $calon_siswa->jenis_kelamin ?? '') == 'P'
                    ? 'selected' : '' }}>
                Perempuan
            </option>

        </select>

    </div>

    <div class="col-12">

        <label class="form-label fw-semibold">
            Alamat *
        </label>

        <textarea name="alamat"
                  class="form-control"
                  rows="4"
                  required>{{ old('alamat', $calon_siswa->alamat ?? '') }}</textarea>

    </div>

</div>

<small class="text-secondary d-block mt-3">
    Kolom bertanda (*) wajib diisi.
</small>

<div class="mt-4 d-flex gap-2">

    <button type="submit"
            class="btn btn-purple"
            @disabled($orangTua->isEmpty())>

        <i class="bi bi-save me-1"></i>
        Simpan

    </button>

    <a href="{{ route('calon-siswa.index') }}"
       class="btn btn-outline-secondary">

        Kembali

    </a>

</div>
