<div>
    <h1>Tambah Kategori</h1>

<form action="/categories/store" method="POST">
    @csrf

    <label>Nama:</label><br>
    <input type="text" name="name"><br><br>

    <label>Deskripsi:</label><br>
    <textarea name="description"></textarea><br><br>

    <button type="submit">Simpan</button>
</form>

<br>
<a href="/categories">Kembali</a>
</div>
