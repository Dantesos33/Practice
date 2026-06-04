<x-layout>
    <x-slot:title>Post</x-slot:title>
    <div class="mx-auto flex w-full items-center justify-center p-4">
        <div class="bg-black text-white p-8 rounded-lg shadow-lg">
            <h1 class="text-2xl">Create Post</h1>
            <p>Create a new post using the form below.</p>

            <form class="mt-4 flex flex-col gap-4" action="{{ route('posts.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="flex justify-center items-center">
                    <label for="image">
                        <img class="cursor-pointer bg-white rounded-full object-cover object-center h-40 w-40"
                            id="imagePreview" src="/no_image.jpg" alt="">
                    </label>
                </div>
                <div class="hidden">
                    <input type="file"
                        onchange="document.getElementById('imagePreview').src = window.URL.createObjectURL(this.files[0])"
                        class="cursor-pointer px-2 py-1 outline-none border" id="image" name="image" required>
                </div>
                <div class="form-group flex flex-col gap-2">
                    <label for="title">Title:</label>
                    <input type="text" class="form-control px-2 py-1 outline-none border border-white" id="title"
                        name="title" value="{{ old('title') }}" required>
                </div>
                <div class="form-group flex flex-col gap-2">
                    <label for="content">Content:</label>
                    <textarea class="form-control px-2 py-1 outline-none border border-white" id="content" name="content" rows="5"
                        required>{{ old('content') }}</textarea>
                </div>
                <button type="submit"
                    class="btn btn-primary cursor-pointer px-4 py-2 rounded-full border border-white hover:bg-white hover:text-black">Create
                    Post</button>
            </form>
        </div>
</x-layout>
