<x-layout>
    <x-slot:title>Home</x-slot:title>
    <div class="container absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center">
        <h1>Welcome to my Laravel App!</h1>
        <p>This is the welcome page.</p>
        <a href={{ route('posts.index') }}>
            <button type="submit"
                class="mt-2 py-2 px-4 border rounded-md bg-black text-white hover:bg-white hover:text-black cursor-pointer">View
                Posts</button>
        </a>
    </div>
</x-layout>
