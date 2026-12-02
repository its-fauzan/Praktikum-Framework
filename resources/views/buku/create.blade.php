<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Tambah Buku</title>
</head>

<body>
  <h1>Tambah Data Buku</h1>

  <form action="{{ route('buku.store') }}" method="POST">
    @csrf

    <div>
      <label>Kode Buku</label><br>
      <input type="text" name="kode_buku" value="{{ old('kode_buku') }}">
      @error('kode_buku')
      <p style="color: red;">{{ $message }}</p>
      @enderror
    </div>
    <br>

    <div>
      <label>Judul Buku</label><br>
      <input type="text" name="judul_buku" value="{{ old('judul_buku') }}">
      @error('judul_buku')
      <p style="color: red;">{{ $message }}</p>
      @enderror
    </div>
    <br>

    <div>
      <label>Kategori</label><br>
      <select name="kategori">
        <option value=""> Pilih Kategori </option>
        <option value="Komik" {{ old('kategori') == 'Komik' ? 'selected' : '' }}>Komik</option>
        <option value="Novel" {{ old('kategori') == 'Novel' ? 'selected' : '' }}>Novel</option>
        <option value="Teknologi" {{ old('kategori') == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
        <option value="Sains" {{ old('kategori') == 'Sains' ? 'selected' : '' }}>Sains</option>
        <option value="Sejarah" {{ old('kategori') == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
      </select>
      @error('kategori')
      <p style="color: red;">{{ $message }}</p>
      @enderror
    </div>
    <br>

    <button type="submit">Simpan</button>
    <a href="{{ route('buku.index') }}">Kembali</a>
  </form>
</body>

</html>