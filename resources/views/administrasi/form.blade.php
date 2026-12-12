
@extends('layouts.app')

@section('title', $title)

@section('content')

<h3 class="fw-bold mb-1">{{ $title }}</h3>

<p class="text-secondary mb-4">
    Lengkapi informasi pada formulir berikut.
</p>

<div class="card p-4">

    @if($errors->any())

        <div class="alert alert-danger">

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

        </div>

    @endif

    @if($route === 'pengguna' && $item)

        <div class="alert alert-info">
            Kosongkan password jika tidak ingin menggantinya.
        </div>

    @endif

    @if($route === 'pendaftaran' && !$item)

        <div class="alert alert-info">
            Nomor pendaftaran dibuat secara otomatis.
            Status awal pendaftaran adalah Menunggu.
        </div>

    @endif

    <form action="{{ $item
                    ? route($route . '.update', $item->id)
                    : route($route . '.store') }}"
          method="POST">

        @csrf

        @if($item)
            @method('PUT')
        @endif

        <div class="row g-3">

            @foreach($fields as $name => $field)

                @php

                    $label = $field[0];
                    $type = $field[1];
                    $options = $field[2] ?? [];
                    $required = $field[3] ?? true;

                    $value = data_get($item, $name);

                    if ($value instanceof \DateTimeInterface) {
                        $value = $value->format('Y-m-d');
                    }

                    $value = $type === 'password'
                        ? ''
                        : old($name, $value ?? '');

                @endphp

                <div class="{{ $type === 'textarea' ? 'col-12' : 'col-md-6' }}">

                    <label for="{{ $name }}"
                           class="form-label fw-semibold">

                        {{ $label }}

                        @if($required)
                            *
                        @endif

                    </label>

                    @if($type === 'select')

                        <select name="{{ $name }}"
                                id="{{ $name }}"
                                class="form-select"
                                @required($required)>

                            <option value="">
                                -- Pilih {{ $label }} --
                            </option>

                            @foreach($options as $key => $option)

                                <option value="{{ $key }}"
                                    @selected((string) $value === (string) $key)>

                                    {{ $option }}

                                </option>

                            @endforeach

                        </select>

                        @if(empty($options))
                            <small class="text-danger">
                                Belum ada data yang dapat dipilih.
                            </small>
                        @endif

                    @elseif($type === 'textarea')

                        <textarea name="{{ $name }}"
                                  id="{{ $name }}"
                                  class="form-control"
                                  rows="4"
                                  @required($required)>{{ $value }}</textarea>

                    @else

                        <input type="{{ $type }}"
                               name="{{ $name }}"
                               id="{{ $name }}"
                               class="form-control"
                               value="{{ $value }}"
                               @if($type === 'number') min="1" @endif
                               @if($type === 'password') minlength="8" autocomplete="new-password" @endif
                               @required($required)>

                    @endif

                </div>

            @endforeach

        </div>

        <small class="text-secondary d-block mt-3">
            Kolom bertanda (*) wajib diisi.
        </small>

        <div class="mt-4 d-flex gap-2">

            <button type="submit" class="btn btn-purple">

                <i class="bi bi-save me-1"></i>
                Simpan

            </button>

            <a href="{{ route($route . '.index') }}"
               class="btn btn-outline-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection
