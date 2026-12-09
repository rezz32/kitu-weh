@extends('layouts.app')
@section('content')

<div class="card mt-5">
  <h2 class="card-header">Data Murids</h2>
  <div class="card-body">

  @if (session('success'))
    <div class="alert alert-success" role="alert"> {{ session('success') }} </div>
  @endif

  <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
    <button type="button" class="btn btn-p3r-primary btn-sm" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
      <i class="fa fa-plus"></i> New
    </button>
  </div>

  <!-- Modal -->
<div class="modal fade" id="staticBackdrop" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content" style="background-color: var(--p3r-navy); border: 1px solid var(--p3r-cyan);">
          <div class="modal-header" style="border-bottom: 1px solid rgba(0, 229, 255, 0.3);">
            <h1 class="modal-title fs-5" id="staticBackdropLabel" style="font-family: 'Montserrat', sans-serif; font-weight: 900; font-style: italic; text-transform: uppercase;">Add New Murid</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
        <form action="{{ route('murids.store') }}" method="POST">
          @csrf
          <div class="modal-body">
            
            <div class="mb-3">
                <label for="inputNis" class="form-label"><strong>NIS:</strong></label>
                <input
                    type="number"
                    name="nis"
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
                    class="form-control @error('no_telp') is-invalid @enderror"
                    id="inputNo_telp"
                    placeholder="08xxxx">
                @error('no_telp')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="inputJk" class="form-label"><strong>Jenis Kelamin:</strong></label>
                <select id="inputJk" name="jk" class="form-control @error('jk') is-invalid @enderror">
                   <option value=''>--Pilih Jenis Kelamin---</option>
                   <option value="laki-laki">laki-laki</option>
                   <option value="perempuan">perempuan</option>
                </select>
                @error('jk')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="inputAlamat" class="form-label"><strong>Alamat:</strong></label>
                <textarea
                    class="form-control @error('alamat') is-invalid @enderror"
                    style="height:120px"
                    name="alamat"
                    id="inputAlamat"
                    placeholder="alamat"></textarea>
                @error('alamat')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

          </div>
          <div class="modal-footer" style="border-top: 1px solid rgba(0, 229, 255, 0.3);">
              <button type="button" class="btn btn-p3r-secondary" data-bs-dismiss="modal">
                <i class="fa-solid fa-xmark me-1"></i>Close</button>
              <button type="submit" class="btn btn-p3r-success"><i class="fa-solid fa-floppy-disk"></i> Submit</button>
            </div>
        </form>

      </div>
    </div>
  </div>

<table class="table table-bordered table-striped mt-4">
  <thead>
    <tr>
      <th width="80px"> No </th>
      <th> Nis </th>
      <th> Nama </th>
      <th> Rombel </th>
      <th> Rayon </th>
      <th> Alamat </th>
      <th> No Telepon </th>
      <th> Jk </th>
      <th width="250px"> Action </th>
    </tr>
  </thead>
  <tbody>
    @forelse ($murids as $murid)
        <tr>
            <td>{{ ++$i }}</td>
            <td>{{ $murid->nis }}</td>
            <td>{{ $murid->nama }}</td>
            <td>{{ $murid->rombel->nama_rombel ?? '-' }}</td>
            <td>{{ $murid->rayon->nama_rayon ?? '-' }}</td>
            <td>{{ $murid->alamat }}</td>
            <td>{{ $murid->no_telp }}</td>
            <td>{{ $murid->jk }}</td>
            <td>
              <form action="{{ route('murids.destroy', $murid->id) }}" method="POST">
                <a class="btn btn-p3r-info btn-sm" href="{{ route('murids.show', $murid->id) }}">
                  <i class="fa-solid fa-list"></i> Show
                </a>
                <a class="btn btn-p3r-primary btn-sm" href="{{ route('murids.edit', $murid->id) }}">
                  <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-p3r-danger btn-sm" onclick="return confirm('Are you sure to delete this data?')">
                  <i class="fa-solid fa-trash"></i> Delete
                </button>
              </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="9" class="text-center">There are no data.</td>
        </tr>
    @endforelse
  </tbody>
</table>

{!! $murids->links() !!}

  </div>
</div>
@endsection