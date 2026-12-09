@extends('layouts.app')

@section('content')

<div class="card mt-5">
  <h2 class="card-header">Edit Rombel</h2>
  <div class="card-body">

    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
        <a class="btn btn-p3r-primary btn-sm" href="{{ route('rombels.index') }}">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('rombels.update', $rombel->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="inputNamaRombel" class="form-label"><strong>Nama Rombel:</strong></label>
            <input
                type="text"
                name="nama_rombel"
                class="form-control @error('nama_rombel') is-invalid @enderror"
                id="inputNamaRombel"
                placeholder="Enter Nama Rombel"
                value="{{ old('nama_rombel', $rombel->nama_rombel) }}">
            @error('nama_rombel')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-p3r-success">
            <i class="fa-solid fa-floppy-disk"></i> Update
        </button>
    </form>

  </div>
</div>
@endsection