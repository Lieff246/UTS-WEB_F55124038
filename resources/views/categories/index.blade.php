<h1>Data Categories</h1>

<a href="/categories/create">+ Tambah Kategori</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
    </tr>

    @foreach ($categories as $category)
    <tr>
        <td>{{ $category->id }}</td>
        <td>{{ $category->name }}</td>
        <td>{{ $category->description }}</td>
        <td>
            <a href="/categories/{{ $category->id }}">Detail</a> |
            <a href="/categories/edit/{{ $category->id }}">Edit</a> |
            <a href="/categories/delete/{{ $category->id }}" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    @endforeach
</table>