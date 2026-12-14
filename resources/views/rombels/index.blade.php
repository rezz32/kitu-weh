@extends('layouts.app')

@section('content')

<div class="card mt-5">
  <h2 class="card-header">Data Rombel</h2>
  <div class="card-body">

    @if (session('success'))
      <div class="alert alert-success" role="alert"> 
          {{ session('success') }} 
      </div>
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
            <h1 class="modal-title fs-5" id="staticBackdropLabel" style="font-family: 'Montserrat', sans-serif; font-weight: 900; font-style: italic; text-transform: uppercase;">Add New Rombel</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          
          <form action="{{ route('rombels.store') }}" method="POST">
            @csrf
            <div class="modal-body">
              
              <div class="mb-3">
                <label for="inputNamaRombel" class="form-label"><strong>Nama Rombel:</strong></label>
                <input
                    type="text"
                    name="nama_rombel"
                    class="form-control @error('nama_rombel') is-invalid @enderror"
                    id="inputNamaRombel"
                    placeholder="Nama Rombel"
                    value="{{ old('nama_rombel') }}">
                @error('nama_rombel')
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
          <th>Nama Rombel</th>
          <th>Total Murid</th>
          <th width="250px">Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($rombels as $rombel)
            <tr>
                <td>{{ ($rombels->currentPage() - 1) * $rombels->perPage() + $loop->iteration }}</td>
                <td>{{ $rombel->nama_rombel }}</td>
                <td>{{ $rombel->murids_count }}</td>

                <td>
                  <form action="{{ route('rombels.destroy', $rombel->id) }}" method="POST">
                    
                    <a class="btn btn-p3r-info btn-sm" href="{{ route('rombels.show', $rombel->id) }}">
                      <i class="fa-solid fa-list"></i> Show
                    </a>

                    <a class="btn btn-p3r-primary btn-sm" href="{{ route('rombels.edit', $rombel->id) }}">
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
                <td colspan="4" class="text-center">There are no data.</td>
            </tr>
        @endforelse
      </tbody>
    </table>

    {!! $rombels->links() !!}

  </div>
</div>
@endsection