    <img src="{{ asset('storage/' . $item->cover_image) }}" 
         alt="{{ $item->title }}" 
         class="object-cover w-full h-full rounded-md group-hover:opacity-60 transition duration-300 ease-in-out relative z-0">

    <div class="absolute inset-0 flex flex-col justify-between items-center p-3 z-20 text-white">
        <div class="opacity-0 -translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-500 ease-in-out">
            {{ $item->title }}
        </div>
        <a href="{{ route('book.show', $item->id) }}">
        <button class="opacity-0 cursor-pointer translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 py-2 px-6  bg-blue-500 text-white hover:bg-blue-700 rounded-md transition-all duration-500 ease-in-out">
            Lihat
        </button>
        </a>
    </div>
