<div>
<h1>Edit Kategori</h1>

<form action="/categories/update/{{ $category->id }}" method="POST">
    @csrf

    <label>Nama:</label><br>
    <input type="text" name="name" value="{{ $category->name }}"><br><br>

    <label>Deskripsi:</label><br>
    <textarea name="description">{{ $category->description }}</textarea><br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="/categories">Kembali</a>
</div>
