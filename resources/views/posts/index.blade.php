<x-layout>
    <x-slot:title>Post</x-slot:title>
    <div class="flex flex-col md:flex-row items-center justify-center h-screen gap-4">
        @foreach ($posts as $post)
            <a href="{{ route('posts.show', $post) }}"
                class="bg-black border-2 w-80 hover:border-black hover:bg-white hover:text-black text-white p-4 rounded-2xl">
                <img src="{{ asset('storage/' . $post->image) }}" alt="" width="300">
                <h5 class="mt-4 font-bold text-2xl">{{ $post->title }}</h5>
                <p class="">{{ $post->content }}</p>
            </a>
        @endforeach
    </div>

    {{-- Pagination --}}
    {{-- <div class="px-8 mt-8">
        {{ $posts->links() }}
    </div> --}}

</x-layout>
