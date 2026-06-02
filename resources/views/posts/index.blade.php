<x-layout>
    <x-slot:title>Post</x-slot:title>
    <div class="flex flex-col md:flex-row gap-4 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
        @foreach ($posts as $post)
            <a href="{{ route('posts.show', $post) }}"
                class="bg-black border-2 hover:border-black hover:bg-white hover:text-black text-white p-4 rounded-2xl">
                <h5 class="text-lg">{{ $post->title }}</h5>
                <p class="">{{ $post->content }}</p>
            </a>
        @endforeach
    </div>

    {{-- Pagination --}}
    {{-- <div class="px-8 mt-8">
        {{ $posts->links() }}
    </div> --}}

</x-layout>
