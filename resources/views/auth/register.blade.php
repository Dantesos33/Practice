<x-layout>
    <x-slot:title>Register</x-slot>
    <div
        class="flex flex-col items-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full max-w-md p-6 bg-black text-white rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4">Register</h1>
        <form action="/register" method="POST">
            @csrf
            <div class="mb-3 flex flex-col">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="outline-none border pl-1" id="name" value="{{ old('name') }}"
                    name="name" required>
            </div>
            <div class="mb-3 flex flex-col">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="outline-none border pl-1" id="email" value="{{ old('email') }}"
                    name="email" required>
            </div>
            <div class="mb-3 flex flex-col">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="outline-none border pl-1" id="password" name="password" required>
            </div>
            <div class="mb-3 flex flex-col">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="outline-none border pl-1" id="password_confirmation"
                    name="password_confirmation" required>
            </div>
            <button type="submit"
                class="mt-2 py-2 px-4 border text-white rounded-md hover:bg-white hover:text-black w-full cursor-pointer">Register</button>
            <div class="mt-4 text-center">
                <a href="/login" class="text-sm text-gray-400 hover:text-gray-200">Already have an account?
                    Login</a>
            </div>

            {{-- Show Errors --}}
            @if ($errors->any())
                <div class="mt-4 text-center text-red-500 border-red-500 border p-2 rounded">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </form>
</x-layout>
