<h3>{{ $judul }}</h3>

@if ($errors->any())
    <div style="color:red; background:#ffe5e5; padding:10px; margin-bottom:10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('backend.user.store') }}" method="POST">
    @csrf

    <!-- Nama -->
    <label>Nama</label><br>
    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan Nama" required><br><br>

    <!-- Email -->
    <label>Email</label><br>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan Email" required><br><br>

    <!-- No HP -->
    <label>No Handphone</label><br>
    <input type="text" name="hp" value="{{ old('hp') }}" placeholder="Masukkan Nomor Handphone" required><br><br>

    <!-- Password -->
    <label>Password</label><br>
    <input type="password" name="password" placeholder="Masukkan Password" required><br><br>

    <!-- Role -->
    <label>Role</label><br>
    <select name="role" required>
        <option value="0" {{ old('role') == 0 ? 'selected' : '' }}>User</option>
        <option value="1" {{ old('role') == 1 ? 'selected' : '' }}>Admin</option>
    </select><br><br>

    <!-- Status -->
    <label>Status</label><br>
    <select name="status" required>
        <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Nonaktif</option>
    </select><br><br>

    <!-- Tombol -->
    <button type="submit">Simpan</button>
    <a href="{{ route('backend.user.index') }}">
        <button type="button">Batal</button>
    </a>
</form>
