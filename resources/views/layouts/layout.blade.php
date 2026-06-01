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
    <header class="flex flex-row items-center justify-between p-4 bg-black text-white">
        <div>
            <a href="{{ route('home') }}" class="text-xl">Logo</a>
        </div>

        <div class="flex items-center gap-4">
            <nav>
                <ul class="flex flex-row gap-4">
                    <li class="border-b-2 border-transparent hover:border-white"><a href="/">Home</a></li>
                    <li class="border-b-2 border-transparent hover:border-white"><a href="/posts">Posts</a></li>
                    <li class="hidden md:block border-b-2 border-transparent hover:border-white"><a
                            href="/contact">Contact</a></li>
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
    </header>
    <main class="flex-1">
        {{ $slot }}
    </main>
    <footer class="p-4 bg-black text-white text-center">
        <p>&copy; {{ date('Y') }} My Laravel App. All rights reserved.</p>
    </footer>
</body>

</html>
