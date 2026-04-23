<div>
    <h1>Detail Buku</h1>

<p><strong>ID:</strong> {{ $book->id }}</p>
<p><strong>Judul:</strong> {{ $book->title }}</p>
<p><strong>Author:</strong> {{ $book->author }}</p>
<p><strong>Tahun:</strong> {{ $book->publish_year }}</p>
<p><strong>Stock:</strong> {{ $book->stock }}</p>
<p><strong>Kategori:</strong> {{ $book->category->name }}</p>

<br>
<a href="/books">Kembali</a></div>
