<x-layout>
    <x-slot:title>Search</x-slot:title>
    <div class="flex flex-col md:flex-row items-center justify-center h-screen gap-4">
        @if ($posts->isEmpty())
            <p class="text-gray-500 rounded-lg px-2 py-4 text-center">No Results found for
                {{ '"' . request('search') . '"' }}</p>
        @else
            @foreach ($posts as $post)
                <a href="{{ route('posts.show', $post) }}"
                    class="w-80 bg-black border-2 hover:border-black hover:bg-white hover:text-black text-white p-4 rounded-2xl">
                    <img src="{{ asset('storage/' . $post->image) }}" alt="" width="300">
                    <h5 class="text-2xl font-bold mt-4">{{ $post->title }}</h5>
                    <p class="">{{ $post->content }}</p>
                </a>
            @endforeach

        @endif

    </div>

    {{-- Pagination --}}
    {{-- <div class="px-8 mt-8">
        {{ $posts->links() }}
    </div> --}}

</x-layout>
