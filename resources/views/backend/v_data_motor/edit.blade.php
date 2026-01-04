@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('backend.data_motor.update', $edit->id) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- Namamotor -->
    <div class="mb-3">
        <label>Nama motor</label>
        <input type="text" name="namamotor" value="{{ old('namamotor', $edit->namamotor) }}" class="form-control">
        @error('namamotor') <small class="text-danger">{{ $message }}</small> @enderror
    </div><br>

    <!-- jenis -->
    <div class="mb-3">
        <label>jenis</label>
        <input type="jenis" name="jenis" value="{{ old('jenis', $edit->jenis) }}" class="form-control">
        @error('jenis') <small class="text-danger">{{ $message }}</small> @enderror
    </div><br>

    <!-- harga -->
    <div class="mb-3">
        <label>harga</label>
        <input type="text" name="harga" value="{{ old('harga', $edit->harga) }}" class="form-control">
        @error('harga') <small class="text-danger">{{ $message }}</small> @enderror
    </div><br>

    {{-- <!-- Password -->
    <div class="mb-3">
        <label>Password (kosongkan jika tidak diubah)</label>
        <input type="password" name="password" class="form-control">
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
    </div><br> --}}

    {{-- <!-- Role -->
    <div class="mb-3">
        <label>Role</label>
    <select name="role" class="form-control">
    <option value="1" {{ $edit->role == 1 ? 'selected' : '' }}>Admin</option>
    <option value="0" {{ $edit->role == 0 ? 'selected' : '' }}>User</option>
    </select>
        @error('role') <small class="text-danger">{{ $message }}</small> @enderror
    </div><br> --}}

    {{-- <!-- Status -->
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
        <option value="1" {{ $edit->status == 1 ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ $edit->status == 0 ? 'selected' : '' }}>Nonaktif</option>
        </select>
        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
    </div><br> --}}

    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
</form>
