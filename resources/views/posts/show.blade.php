<x-layout>
    <x-slot:title>Post</x-slot:title>
    <div class="flex flex-col md:flex-row items-center justify-center h-screen gap-4">
        <div class="max-w-80 flex flex-col bg-black text-white rounded-lg p-4">
            <img src="{{ asset('storage/' . $post->image) }}" alt="" width="300">
            <h1 class="text-2xl font-bold mt-2">{{ $post->title }}</h1>
            <p class="mb-2">{{ $post->content }}</p>
            <div class="flex gap-2 justify-center">
                <a href="{{ route('posts.edit', $post) }}"><button
                        class="cursor-pointer px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Edit</button></a>
                <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="cursor-pointer px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Delete</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>
