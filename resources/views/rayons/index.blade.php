@extends('layouts.app')
@section('content')

<div class="card mt-5">
  <h2 class="card-header">Data Rayon</h2>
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
            <h1 class="modal-title fs-5" id="staticBackdropLabel" style="font-family: 'Montserrat', sans-serif; font-weight: 900; font-style: italic; text-transform: uppercase;">Add New Rayon</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          
          <form action="{{ route('rayons.store') }}" method="POST">
            @csrf
            <div class="modal-body">
              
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
          <th width="80px">No</th>
          <th>Nama Rayon</th>
          <th>Nama PS</th>
          <th>Nomor PS</th>
          <th>Jumlah Murid</th>
          <th width="250px">Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($rayons as $rayon)
            <tr>
                <td>{{ ($rayons->currentPage() - 1) * $rayons->perPage() + $loop->iteration }}</td>
                <td>{{ $rayon->nama_rayon }}</td>
                <td>{{ $rayon->ps}}</td>
                <td>{{ $rayon->no_ps}}</td>
                <td>{{ $rayon->murids_count}}</td>

                <td>o
                  <form action="{{ route('rayons.destroy', $rayon->id) }}" method="POST">
                    <a class="btn btn-p3r-info btn-sm" href="{{ route('rayons.show', $rayon->id) }}">
                      <i class="fa-solid fa-list"></i> Show
                    </a>
                    <a class="btn btn-p3r-primary btn-sm" href="{{ route('rayons.edit', $rayon->id) }}">
                      <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-p3r-danger btn-sm" onclick="return confirm('Are you sure you want to delete this data?')">
                      <i class="fa-solid fa-trash"></i> Delete
                    </button>
                  </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center">There are no data.</td>
            </tr>
        @endforelse
      </tbody>
    </table>

    {!! $rayons->links() !!}

  </div>
</div>
@endsection