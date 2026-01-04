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

<form action="{{ route('backend.data_motor.store') }}" method="POST">
    @csrf

    <!-- Namamotor -->
    <label>namamotor</label><br>
    <input type="text" name="namamotor" value="{{ old('namamotor') }}" placeholder="Masukkan Namamotor" required><br><br>

    <!-- jenis -->
    <label>jenis</label><br>
    <input type="jenis" name="jenis" value="{{ old('jenis') }}" placeholder="Masukkan jenis" required><br><br>

    <!-- harga -->
    <label>harga</label><br>
    <input type="harga" name="harga" value="{{ old('harga') }}" placeholder="Masukkan harga" required><br><br>
    
    <!-- Tombol -->
    <button type="submit">Simpan</button>
    <a href="{{ route('backend.data_motor.index') }}">
        <button type="button">Batal</button>
    </a>
</form>
