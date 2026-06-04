<x-layout>
    <x-slot:title>Post</x-slot:title>
    <div class="mx-auto flex w-full items-center justify-center p-4">
        <div class="bg-black text-white p-8 rounded-lg shadow-lg">
            <h1 class="text-2xl">Edit Post</h1>
            <p>Update the post using the form below.</p>

            <form class="mt-4 flex flex-col gap-4" action="{{ route('posts.update', $post) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="flex justify-center items-center">
                    <label for="image">
                        <img class="cursor-pointer bg-white rounded-full object-cover object-center h-40 w-40"
                            id="imagePreview" src={{ asset('storage/' . $post->image) }} alt="">
                    </label>
                </div>
                <div class="hidden">
                    <input type="file" value="{{ $post->image }}"
                        onchange="document.getElementById('imagePreview').src = window.URL.createObjectURL(this.files[0])"
                        class="cursor-pointer px-2 py-1 outline-none border" id="image" name="image"
                        accept="image/*">
                </div>
                <div class="form-group flex flex-col gap-2">
                    <label for="title">Title:</label>
                    <input type="text" class="form-control px-2 py-1 outline-none border border-white" id="title"
                        name="title" value="{{ old('title', $post->title) }}" required>
                </div>
                <div class="form-group flex flex-col gap-2">
                    <label for="content">Content:</label>
                    <textarea class="form-control px-2 py-1 outline-none border border-white" id="content" name="content" rows="5"
                        required>{{ old('content', $post->content) }}</textarea>
                </div>
                <button type="submit"
                    class="btn btn-primary cursor-pointer px-4 py-2 rounded-full border border-white hover:bg-white hover:text-black">Update
                    Post</button>
            </form>
        </div>
    </div>
</x-layout>
