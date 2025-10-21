<div x-data="{ openModal: false, mode: 'detail' }" class="relative">
    <!-- CARD -->
    <div class="relative w-42 h-54 shadow-xl bg-gray-800 rounded-md overflow-hidden group animate-fade-up"
         style="animation-delay: {{ $loop->index * 0.2 }}s;">
        <img src="{{ asset('storage/' . $item->cover_image) }}" alt="{{ $item->title }}"
             class="object-cover w-full h-full rounded-md group-hover:opacity-60 transition duration-300 ease-in-out">
        <div class="absolute inset-0 flex flex-col justify-between items-center p-3 text-white">
            <div class="opacity-0 -translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-500">
                {{ $item->title }}
            </div>
            <button 
                @click="openModal = true; mode = 'detail'"
                class="opacity-0 cursor-pointer translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 py-2 px-6 bg-blue-500 hover:bg-blue-700 rounded-md transition-all duration-500">
                Lihat
            </button>
        </div>
    </div>

    <!-- MODAL (1 saja) -->
    <div x-show="openModal" x-transition x-cloak
         class="fixed inset-0 bg-black/60 flex items-center justify-center z-50">
        <div @click.outside="openModal = false"
             class="bg-white dark:bg-gray-800 rounded-lg w-[500px] p-6 relative shadow-xl">
            <button @click="openModal = false"
                    class="absolute top-2 right-2 text-gray-400 hover:text-gray-600">✕</button>

            <!-- MODE DETAIL -->
            <template x-if="mode === 'detail'">
                <div>
                    <img src="{{ asset('storage/' . $item->cover_image) }}" alt="{{ $item->title }}"
                         class="w-40 h-56 object-cover mx-auto rounded mb-3">
                    <h2 class="text-lg font-bold mb-2 text-gray-900 dark:text-white">{{ $item->title }}</h2>
                    <p class="text-sm text-gray-700 dark:text-gray-300 mb-1">Penulis: {{ $item->author }}</p>
                    <p class="text-sm text-gray-700 dark:text-gray-300 mb-1">Penerbit: {{ $item->publisher }}</p>
                    <p class="text-sm text-gray-700 dark:text-gray-300 mb-1">Tahun: {{ $item->year_published }}</p>
                    <p class="text-sm text-gray-700 dark:text-gray-300 mb-4">Stok: {{ $item->stock }}</p>

                    <button 
                        @click="mode = 'borrow'"
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-md">
                        Pinjam Buku
                    </button>
                </div>
            </template>

            <!-- MODE PINJAM -->
            <template x-if="mode === 'borrow'">
                <form action="{{ route('book.borrow') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="book_id" value="{{ $item->id }}">
                    <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">Form Peminjaman</h2>
                    <div>
                        <label class="block text-sm text-gray-700 dark:text-gray-300">Nomor Kontak</label>
                        <input type="number" name="contact"
                               class="w-full mt-1 p-2 border rounded-md dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
  <label class="block text-sm text-gray-700 dark:text-gray-300">Jumlah Buku</label>
  <input type="number" name="quantity" min="1" max="{{ $item->stock }}" value="1"
         class="w-full mt-1 p-2 border rounded-md dark:bg-gray-700 dark:text-white">
</div>

                    <div>
                        <label class="block text-sm text-gray-700 dark:text-gray-300">Tanggal Pinjam</label>
                        <input type="date" name="borrowed_at"
                               class="w-full mt-1 p-2 border rounded-md dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700 dark:text-gray-300">Tanggal Kembali</label>
                        <input type="date" name="due_at"
                               class="w-full mt-1 p-2 border rounded-md dark:bg-gray-700 dark:text-white">
                    </div>
                    <div class="flex justify-between">
                        <button type="button" @click="mode = 'detail'"
                                class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                            Kembali
                        </button>
                        <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">
                            Kirim
                        </button>
                    </div>
                </form>
            </template>
        </div>
    </div>
</div>
