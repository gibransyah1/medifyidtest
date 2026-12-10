<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>test</title>
</head>
<body>
    <h1>test</h1>
    <a href="{{ route('create') }}" class="btn btn-primary">
        + Tambah Kategori
    </a>

    <table border="1">

                <thead >
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kode</th> 
                        <th width="160">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($kategoriItems as $kategoriItem)
                        <tr>
                            <td>{{$kategoriItem->id}}</td>
                            <td>
                                {{ $kategoriItem->nama }}
                            </td>

                            <td>{{ $kategoriItem->kode }}</td>

                            <td>
                                <a href="{{ route('edit', $kategoriItem->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('destroy', $kategoriItem->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>

                            
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Belum ada data.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
</body>
</html>