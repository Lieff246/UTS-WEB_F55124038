<div>
    <h1>Data Books</h1>

<a href="/books/create">+ Tambah Buku</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Author</th>
        <th>Tahun</th>
        <th>Stock</th>
        <th>Kategori</th>
        <th>Aksi</th>
    </tr>

    @foreach ($books as $book)
    <tr>
        <td>{{ $book->id }}</td>
        <td>{{ $book->title }}</td>
        <td>{{ $book->author }}</td>
        <td>{{ $book->publish_year }}</td>
        <td>{{ $book->stock }}</td>
        <td>{{ $book->category->name }}</td>
        <td>
            <a href="/books/{{ $book->id }}">Detail</a> |
            <a href="/books/edit/{{ $book->id }}">Edit</a> |
            <a href="/books/delete/{{ $book->id }}" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    @endforeach
</table></div>
