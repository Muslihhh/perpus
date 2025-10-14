<x-app>
  @include('zero.zerosection')
  <hr class=" dark:text-gray-300">
  @include('kenapa.reason')
  <hr class=" dark:text-gray-300">
  <div>
    <form action="">
      <input type="text" name="search" placeholder="Cari buku..." class="w-full p-3 rounded-md border border-gray-300 focus:outline-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300" value="{{ request('search') }}">
    </form>
  </div>
  <div id="buku" class="flex justify-center m-auto bg-gray-200 dark:bg-gray-900 p-3" >
    <div class="grid lg:grid-cols-6 md:grid-cols-4 sm:grid-cols-2 gap-4">
    @foreach ($books as $item)
        <div class=" relative min-w-36 h-48 shadow-xl bg-gray-800 rounded-md overflow-hidden group animate-fade-up" 
         style="animation-delay: {{ $loop->index * 0.2 }}s;">
        @include('card.book')
        </div>
        @endforeach
    </div>
  </div>
  
</x-app>