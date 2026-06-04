<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }} - {{ config('app.name', 'Laravel') }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex flex-col min-h-screen">
    <header class="p-4 bg-black text-white">
        <div class="flex flex-row items-center justify-between">
            <div>
                <a href="{{ route('home') }}" class="text-xl">Logo</a>
            </div>


            {{-- Search Bar --}}
            <div class="w-full max-w-md mx-auto p-4 hidden md:block sm:max-w-xl md:max-w-2xl overflow-hidden">
                <form action="{{ route('posts.search') }}" method="GET"
                    class="relative flex items-center w-full h-12 rounded-lg focus-within:shadow-md bg-white border border-gray-300 overflow-hidden transition-all duration-300">
                    @csrf
                    <!-- Search Icon (Left) -->
                    <div class="grid place-items-center h-full w-12 text-gray-400">
                        <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <!-- Input Field -->
                    <input
                        class="peer h-full w-full outline-none text-sm text-gray-700 pr-2 bg-transparent placeholder-gray-400"
                        type="text" id="search" name="search" placeholder="Search products or articles..."
                        value="{{ request('search') }}" />

                    <!-- Action Button (Right) -->
                    <button type="submit"
                        class="h-full cursor-pointer border-2 border-black hover:bg-gray-800 bg-black text-white font-medium px-4 text-sm sm:px-6 transition-colors duration-200">
                        <span class="hidden sm:inline">Search</span>
                        <span class="sm:hidden">
                            <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </span>
                    </button>
                </form>
            </div>

            <div class="flex items-center gap-4">
                <nav>
                    <ul class="flex flex-row gap-4">
                        <li class="border-b-2 border-transparent hover:border-white"><a href="/">Home</a></li>
                        <li class="border-b-2 border-transparent hover:border-white"><a href="/posts">Posts</a></li>
                        {{-- <li class="hidden md:block border-b-2 border-transparent hover:border-white"><a
                                href="/contact">Contact</a></li> --}}
                    </ul>
                </nav>

                @guest
                    <a href="{{ route('login') }}"
                        class="cursor-pointer border border-white hover:text-black hover:bg-white px-4 py-2 rounded-lg">
                        Signin
                    </a>
                @endguest

                @auth
                    <form action="/logout" method="POST">
                        @csrf
                        <button
                            class="cursor-pointer border border-red-500 text-red-500 hover:text-white hover:bg-red-500 px-4 py-2 rounded-lg">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
        <div class="w-full mx-auto md:hidden p-4 overflow-hidden">
            <form action="#" method="GET"
                class="relative flex items-center w-full h-12 rounded-lg focus-within:shadow-md bg-white border border-gray-300 overflow-hidden transition-all duration-300">
                @csrf
                <!-- Search Icon (Left) -->
                <div class="grid place-items-center h-full w-12 text-gray-400">
                    <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <!-- Input Field -->
                <input
                    class="peer h-full w-full outline-none text-sm text-gray-700 pr-2 bg-transparent placeholder-gray-400"
                    type="text" id="search" name="search" placeholder="Search products or articles..."
                    value="{{ request('search') }}" required />

                <!-- Action Button (Right) -->
                <button type="submit"
                    class="h-full cursor-pointer border-2 border-black hover:bg-gray-800 bg-black text-white font-medium px-4 text-sm sm:px-6 transition-colors duration-200">
                    <span class="hidden sm:inline">Search</span>
                    <span class="sm:hidden">
                        <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </span>
                </button>
            </form>
        </div>
    </header>
    <main class="flex-1">
        {{ $slot }}
    </main>
    <footer class="p-4 bg-black text-white text-center">
        <p>&copy; {{ date('Y') }} My Laravel App. All rights reserved.</p>
    </footer>
</body>

</html>
