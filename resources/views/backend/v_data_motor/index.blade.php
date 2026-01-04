@extends('backend.v_layouts.app')
@section('content')

<h3 class="mb-4 fw-bold text-primary text-center">{{ $judul }}</h3>

<div class="d-flex justify-content-center mb-3">
    <a href="{{ route('backend.data_motor.create') }}" class="btn btn-primary btn-sm">
        
        +Data motor
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8"> {{-- ukuran tabel diperkecil --}}
       <form action="{{ route('backend.data_motor.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text"
               name="search"
               class="form-control"
               placeholder="Cari nama motor atau jenis..."
               value="{{ request('search') }}">

        <button class="btn btn-primary" type="submit">
            Cari
        </button>
    </div>
</form> 
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">

                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Motor</th>
                        <th>Jenis</th>
                        <th>Harga</th>
                        <th style="width: 170px;">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-center">
                    @foreach ($index as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="text-start">{{ $row->namamotor }}</td>
                            <td class="text-start">{{ $row->jenis }}</td>
                            <td class="text-start">{{ $row->harga }}</td>
                            <td>

                                <a href="{{ route('backend.data_motor.edit', $row->id) }}"
                                   class="btn btn-warning btn-sm mb-1">
                                    ganti
                                </a>

                                <form action="{{ route('backend.data_motor.destroy', $row->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')"
                                            class="btn btn-primary btn-sm">
                                        Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
