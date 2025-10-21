<x-app>
    @include('zero.zerosection')
    <hr class=" dark:text-gray-300">
    @include('kenapa.reason')
    <hr class=" dark:text-gray-300">
    <div>
        <form action="{{ route('index') }}#buku" method="GET">
            @csrf
            <input type="text" name="search" placeholder="Cari buku..."
                class="w-full p-3 rounded-md border border-gray-300 focus:outline-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300"
                value="{{ request('search') }}">
                <select name="category" class="p-2 mt-1 border border-gray-300 focus:outline-blue-500 rounded-md no-scrollbar dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300">
        <option value="">Semua Kategori</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->name }}" {{ request('category') == $cat->name ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">
        Cari
    </button>
                
        </form>
    </div>
    @if (request('search') || request('category'))
        
    <div x-data="{ expanded: false }">
        <div class=" text-2xl font-semibold w-full border-b border-gray-400 pb-1">
          @if (request('search') && request('category'))
            Hasil pencarian untuk "<span >{{ request('search') }}</span>" 
            di kategori "<span>{{ request('category') }}</span>"
        @elseif (request('search'))
            Hasil pencarian untuk "<span >{{ request('search') }}</span>"
        @elseif (request('category'))
            Buku pada kategori "<span>{{ request('category') }}</span>"
        @endif
        </div>
        <div class="w-full bg-gray-200 dark:bg-gray-900 p-3">
            <div id="buku" class="flex no-scrollbar w-full transition-all duration-500"
                :class="expanded ? 'flex-wrap justify-center overflow-y-auto max-h-[1000px]' :
                    'overflow-x-auto whitespace-nowrap'">
                <div class="flex gap-6" :class="expanded ? 'flex-wrap justify-center' : 'flex-nowrap'">
                    @foreach ($books as $item)
                        @include('card.book')
                    @endforeach
                </div>
            </div>

            <!-- Tombol lihat selengkapnya -->
        </div>
        <div class="text-center mt-4">
            <button @click="expanded = !expanded"
                class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-md hover:bg-blue-700 transition">
                <span x-text="expanded ? 'Tampilkan Lebih Sedikit' : 'Lihat Selengkapnya'" class="mr-1"></span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-5 inline" :class="expanded ? 'rotate-180' : ''">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                </svg>

            </button>
        </div>
    </div>
    @else
    <hr>
    <div x-data="{ expanded: false }">
        <div class=" text-2xl font-semibold w-full border-b border-gray-400 pb-1">Buku Terbaru</div>
        <div class="w-full bg-gray-200 dark:bg-gray-900 p-3">
            <div id="buku" class="flex no-scrollbar w-full transition-all duration-500"
                :class="expanded ? 'flex-wrap justify-center overflow-y-auto max-h-[1000px]' :
                    'overflow-x-auto whitespace-nowrap'">
                <div class="flex gap-6" :class="expanded ? 'flex-wrap justify-center' : 'flex-nowrap'">
                    @foreach ($latestBooks as $item)
                        @include('card.book')
                    @endforeach
                </div>
            </div>

            <!-- Tombol lihat selengkapnya -->
        </div>
        <div class="text-center mt-4">
            <button @click="expanded = !expanded"
                class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-md hover:bg-blue-700 transition">
                <span x-text="expanded ? 'Tampilkan Lebih Sedikit' : 'Lihat Selengkapnya'" class="mr-1"></span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-5 inline" :class="expanded ? 'rotate-180' : ''">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                </svg>

            </button>
        </div>
    </div>
    <hr>
    <div x-data="{ expanded: false }">
        <div class=" text-2xl font-semibold w-full border-b border-gray-400 pb-1">Novel Remaja</div>
        <div class="w-full bg-gray-200 dark:bg-gray-900 p-3">
            <div id="buku" class="flex no-scrollbar w-full transition-all duration-500"
                :class="expanded ? 'flex-wrap justify-center overflow-y-auto max-h-[1000px]' :
                    'overflow-x-auto whitespace-nowrap'">
                <div class="flex gap-6" :class="expanded ? 'flex-wrap justify-center' : 'flex-nowrap'">
                    @foreach ($novelBooks as $item)
                        @include('card.book')
                    @endforeach
                </div>
            </div>

            <!-- Tombol lihat selengkapnya -->
        </div>
        <div class="text-center mt-4">
            <button @click="expanded = !expanded"
                class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-md hover:bg-blue-700 transition">
                <span x-text="expanded ? 'Tampilkan Lebih Sedikit' : 'Lihat Selengkapnya'" class="mr-1"></span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-5 inline" :class="expanded ? 'rotate-180' : ''">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                </svg>

            </button>
        </div>
    </div>
    @endif
</x-app>
