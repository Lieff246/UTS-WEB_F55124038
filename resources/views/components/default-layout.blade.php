@props(['title', 'section_title' => 'Menu'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="='ie-edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" type="text/css"
    href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">
    <link rel="stylesheet" type="text/css"
    href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/fill/style.css">
    <title>{{ $title }}</title>
</head>
<body>
    <main x-data="{ open:false }">
        <header>
            class="flex items center justify-between sm:justify-start gap-8 bg-white border-b border-zinc-300 sticky top-0 px-3 sm:px-8 py-4>
            <h2 class= "text-lg sm:text-xl font-bold">Haloo</h2>;
            <nav>
                <ul class="hidden sm:flex">
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'text-black' : 'text-zinc-500' }}
                        block px-2 py-1 rounded font-semifold hover:text-black text-sm">Dashboard</a>
                    </li>
                    <li>
                        <a href="{{ route('books.index') }}" class="{{ request()->is('books') ? 'text-black' : 'text-zinc-500' }}
                        block px-2 py-1 rounded font-semifold hover:text-black text-sm">Books</a>
                    </li>
                    <li>
                        <a href="{{ route('categories.index') }}" class="{{ request()->is('categories') ? 'text-black' : 'text-zinc-500' }}
                        block px-2 py-1 rounded font-semifold hover:text-black text-sm">Categories</a>
                    </li>
                </ul>
            </nav>

            <div x-show="open" class="bg-white border border-zinc-300 shadow-lg sm-hidden absolute top-12 right-3">
                <ul class="flex flex-col gap-2">
                    <li x-on:click="open = !open">
                        <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-zinc-600 text-sm hover:bg-gray-100">Dashboard</a>
                    </li>
                    <li x-on:click="open = !open">
                        <a href="{{ route('books') }}" class="block px-4 py-2 text-zinc-600 text-sm hover:bg-gray-100">Books</a>
                    </li>
                    <li x-on:click="open = !open">
                        <a href="{{ route('categories') }}" class="block px-4 py-2 text-zinc-600 text-sm hover:bg-gray-100">Categories</a>
                    </li>
                </ul>
            </div>
        </header>
        
    </main>
</body>
</html>