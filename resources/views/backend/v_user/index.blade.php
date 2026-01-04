@extends('backend.v_layouts.app')
@section('content')

<h3 class="mb-4 fw-bold text-primary text-center">{{ $judul }}</h3>

<div class="d-flex justify-content-center mb-3">
    <a href="{{ route('backend.user.create') }}" class="btn btn-primary btn-sm">
        + Tambah User
    </a>
</div>
<form action="{{ route('backend.user.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text"
               name="search"
               class="form-control"
               placeholder="Cari nama atau email..."
               value="{{ request('search') }}">
        <button class="btn btn-primary" type="submit">
            Cari
        </button>
    </div>
</form>

<div class="row justify-content-center">
    <div class="col-md-8"> {{-- ukuran tabel diperkecil --}}
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">

                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>NO HP</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th style="width: 170px;">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-center">
                    @foreach ($index as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="text-start">{{ $row->nama }}</td>
                            <td class="text-start">{{ $row->email }}</td>

                            <td>{{ $row->hp }}</td>

                            <td>
                                <span class="badge {{ $row->role == 1 ? 'bg-primary' : 'bg-secondary' }}">
                                    {{ $row->role == 1 ? 'Admin' : 'User' }}
                                </span>
                            </td>

                            <td>
                                <span class="badge {{ $row->status == 1 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $row->status == 1 ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>

                            <td>

                                <a href="{{ route('backend.user.edit', $row->id) }}"
                                   class="btn btn-warning btn-sm mb-1">
                                    Edit
                                </a>

                                <form action="{{ route('backend.user.destroy', $row->id) }}"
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
