@extends('layouts.app')
@section('content')

<div class="card mt-5">
  <h2 class="card-header">Add New Rayon</h2>
  <div class="card-body">

    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <a class="btn btn-p3r-primary btn-sm" href="{{ route('rayons.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
    </div>

    <form action="{{ route('rayons.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="inputNamaRayon" class="form-label"><strong>Nama Rayon:</strong></label>
            <input
                type="text"
                name="nama_rayon"
                value="{{ old('nama_rayon') }}"
                class="form-control @error('nama_rayon') is-invalid @enderror"
                id="inputNamaRayon"
                placeholder="Nama Rayon">
            @error('nama_rayon')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="inputNamaPS" class="form-label"><strong>Nama PS:</strong></label>
            <input
                type="text"
                name="ps"
                value="{{ old('ps') }}"
                class="form-control @error('ps') is-invalid @enderror"
                id="inputNamaPS"
                placeholder="Nama PS">
            @error('nama_rayon')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="inputNoPS" class="form-label"><strong>No PS:</strong></label>
            <input
                type="number"
                name="no_ps"
                value="{{ old('no_ps') }}"
                class="form-control @error('no_ps') is-invalid @enderror"
                id="inputNoPS"
                placeholder="No PS">
            @error('no_ps')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-p3r-success"><i class="fa-solid fa-floppy-disk"></i> Submit</button>
    </form>

  </div>
</div>
@endsection