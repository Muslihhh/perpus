<x-app>
    <h2 class="text-xl font-bold mb-4">Daftar Buku yang Dipinjam</h2>

<table class="w-full border-collapse border border-gray-700">
    <thead class="bg-gray-800 text-white">
        <tr>
            <th class="p-2">Judul</th>
            <th class="p-2">Jumlah</th>
            <th class="p-2">Tanggal Pinjam</th>
            <th class="p-2">Jatuh Tempo</th>
            <th class="p-2">Status</th>
        </tr>
    </thead>
    <tbody class="text-gray-800 dark:text-gray-200">
        @foreach($borrows as $borrow)
        <tr class="border border-gray-700 text-center">
            <td class="p-2">{{ $borrow->book->title }}</td>
            <td class="p-2">{{ $borrow->quantity }}</td>
            <td class="p-2">{{ $borrow->borrowed_at }}</td>
            <td class="p-2">{{ $borrow->due_at }}</td>
            <td class="p-2 capitalize">{{ $borrow->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</x-app>