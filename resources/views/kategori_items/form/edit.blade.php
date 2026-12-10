<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tambah Kategori</h1>
    <form method="POST" action="{{ route('update') }}">
        @csrf
            @method('PUT')
        <label class="form-label">Nama Barang</label>

    <input type="text"
           name="nama"
           value="{{$kategoriItems->nama}}"
           placeholder="Masukkan Nama">

    <input type="text"
           name="kode"
           value="{{$kategoriItems->kode}}"
           placeholder="Masukkan kode">

           <button type="submit" >
                Update
            </button>
    </form>
</body>
</html>