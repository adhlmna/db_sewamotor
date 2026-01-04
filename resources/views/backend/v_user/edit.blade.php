@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('backend.user.update', $edit->id) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- Nama -->
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama', $edit->nama) }}" class="form-control">
        @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
    </div><br>

    <!-- Email -->
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $edit->email) }}" class="form-control">
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
    </div><br>

    <!-- HP -->
    <div class="mb-3">
        <label>Nomor HP</label>
        <input type="text" name="hp" value="{{ old('hp', $edit->hp) }}" class="form-control">
        @error('hp') <small class="text-danger">{{ $message }}</small> @enderror
    </div><br>

    {{-- <!-- Password -->
    <div class="mb-3">
        <label>Password (kosongkan jika tidak diubah)</label>
        <input type="password" name="password" class="form-control">
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
    </div><br> --}}

    <!-- Role -->
    <div class="mb-3">
        <label>Role</label>
    <select name="role" class="form-control">
    <option value="1" {{ $edit->role == 1 ? 'selected' : '' }}>Admin</option>
    <option value="0" {{ $edit->role == 0 ? 'selected' : '' }}>User</option>
    </select>
        @error('role') <small class="text-danger">{{ $message }}</small> @enderror
    </div><br>

    <!-- Status -->
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
        <option value="1" {{ $edit->status == 1 ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ $edit->status == 0 ? 'selected' : '' }}>Nonaktif</option>
        </select>
        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
    </div><br>

    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
</form>
