<div>
    <h1>Edit Buku</h1>

<form action="/books/update/{{ $book->id }}" method="POST">
    @csrf

    <label>Judul:</label><br>
    <input type="text" name="title" value="{{ $book->title }}"><br><br>

    <label>Author:</label><br>
    <input type="text" name="author" value="{{ $book->author }}"><br><br>

    <label>Tahun:</label><br>
    <input type="number" name="publish_year" value="{{ $book->publish_year }}"><br><br>

    <label>Stock:</label><br>
    <input type="number" name="stock" value="{{ $book->stock }}"><br><br>

    <label>Kategori:</label><br>
    <select name="category_id">
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" 
                {{ $book->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select><br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="/books">Kembali</a>
</div>
