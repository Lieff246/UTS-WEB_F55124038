<div>
<h1>Tambah Buku</h1>

<form action="/books/store" method="POST">
    @csrf

    <label>Judul:</label><br>
    <input type="text" name="title"><br><br>

    <label>Author:</label><br>
    <input type="text" name="author"><br><br>

    <label>Tahun:</label><br>
    <input type="number" name="publish_year"><br><br>

    <label>Stock:</label><br>
    <input type="number" name="stock"><br><br>

    <label>Kategori:</label><br>
    <select name="category_id">
        @foreach ($categories as $category)
            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>
        @endforeach
    </select><br><br>

    <button type="submit">Simpan</button>
</form>

<br>
<a href="/books">Kembali</a>
</div>
