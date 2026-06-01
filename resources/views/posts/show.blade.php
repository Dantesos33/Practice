<x-layout>
    <x-slot:title>Post</x-slot:title>
    <div
        class="bg-black p-4 text-white rounded-2xl flex flex-col gap-2 absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
        <h1 class="text-2xl font-bold">{{ $post->title }}</h1>
        <p>{{ $post->content }}</p>
        <div class="flex gap-2">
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
</x-layout>
