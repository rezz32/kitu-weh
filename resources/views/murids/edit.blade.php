@extends('layouts.app')php

@section('content')

<div class="card mt-5">
  <h2 class="card-header">Edit Murid</h2>
  <div class="card-body">

    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a class="btn btn-p3r-primary btn-sm" href="{{ route('murids.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
    </div>

    <form action="{{ route('murids.update',$murid->id) }}" method="POST">
        @csrf
        @method('PUT')

     <div class="mb-3">
            <label for="inputNis" class="form-label"><strong>NIS:</strong></label>
            <input
                type="number"
                name="nis"
                value="{{ old('nis', $murid->nis) }}"
                class="form-control @error('nis') is-invalid @enderror"
                id="inputNis"
                placeholder="Nis">
            @error('nis')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

         <div class="mb-3">
            <label for="inputNama" class="form-label"><strong>Nama:</strong></label>
            <input
                type="text"
                name="nama"
                value="{{ old('nama', $murid->nama) }}"
                class="form-control @error('nama') is-invalid @enderror"
                id="inputNama"
                placeholder="Name">
            @error('nama')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

         <div class="mb-3">
    <label for="rombel_id" class="form-label">Rombel</label>
    <select name="rombel_id" id="rombel_id" class="form-control" required>
        <option value="">-- Pilih Rombel --</option>
        @foreach($rombels as $rombel)
            <option value="{{ $rombel->id }}" {{ old('rombel_id', $murid->rombel_id ?? '') == $rombel->id ? 'selected' : '' }}>
                {{ $rombel->nama_rombel }}
            </option>
        @endforeach
    </select>
</div>

         <div class="mb-3">
    <label for="rayon_id" class="form-label"><strong>Rayon:</strong></label>
    <select name="rayon_id" id="rayon_id" class="form-control @error('rayon_id') is-invalid @enderror" required>
        <option value="">-- Pilih Rayon --</option>
        @foreach($rayons as $rayon)
            <option value="{{ $rayon->id }}" {{ old('rayon_id', $murid->rayon_id ?? '') == $rayon->id ? 'selected' : '' }}>
                {{ $rayon->nama_rayon }}
            </option>
        @endforeach
    </select>
    @error('rayon_id')
        <div class="form-text text-danger">{{ $message }}</div>
    @enderror
</div>

         <div class="mb-3">
            <label for="inputNo_telp" class="form-label"><strong>No_telp:</strong></label>
            <input
                type="number"
                name="no_telp"
                value="{{ old('no_telp', $murid->no_telp) }}"
                class="form-control @error('no_telp') is-invalid @enderror"
                id="inputNo_telp"
                placeholder="08xxxx">
            @error('no_telp')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

         <div class="mb-3">
            <label for="inputJk" class="form-label"><strong>jenis kelamin:</strong></label>
           <select id="inputJk" name="jk" class="form-control" @error('jk') is-invalid @enderror">
           <option>--Pilih Jenis Kelamin---</option>
           <option value="laki-laki" {{ old('jk', $murid->jk) == 'laki-laki' ? 'selected' : '' }}>laki-laki</option>
           <option value="perempuan" {{ old('jk', $murid->jk) == 'perempuan' ? 'selected' : '' }}>perempuan</option>
           </select>

            @error('jk')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="inputAlamat" class="form-label"><strong>Alamat:</strong></label>
            <textarea
                class="form-control @error('alamat') is-invalid @enderror"
                style="height:150px"
                name="alamat"
                id="inputAlamat"
                placeholder="alamat">{{ old('alamat', $murid->alamat) }}</textarea>
            @error('alamat')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-p3r-success"><i class="fa-solid fa-floppy-disk"></i> Submit</button>
    </form>

  </div>
</div>
@endsection