<x-default-layout title="Dashboard" section_title="Dashboard">
    <div class="grid sm:grid-cols 2 md:grid-cols-3 gap-4">
        <div class="text-zinc-600 text sm">Total Buku</div>
        <div class="text-2xl font-bold">10</div>
        <div class="text-zinc-600 text sm">Total Kategori</div>
        <div class="text-2xl font-bold">3</div>
    </div>

    <div class="grid grid-cols-3 gap-4">
        <div class="col-span-3 sm:col-span-2 overflow-x-auto">
            <table class="min-w-full bg-white shadow">
                <thead>
                    <tr>
                        <th class="py-3 px-6 text-left">#</th>
                        <th class="py-3 px-6 text-left">Books</th>
                        <th class="py-3 px-6 text-center">Total Buku</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</x-default-layout>