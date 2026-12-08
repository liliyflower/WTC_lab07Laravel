<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Contact App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-900 antialiased">
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center gap-8">
                    <a href="{{ route('contacts.index') }}" class="text-lg font-bold tracking-wide text-red-600 uppercase">
                        Contact App
                    </a>
                    <div class="flex items-center gap-4 text-sm font-medium">
                        <a href="#" class="text-gray-600 hover:text-gray-900">Companies</a>
                        <a href="{{ route('contacts.index') }}" class="text-blue-600 font-semibold">Contacts</a>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <a href="#" class="rounded-md border border-gray-300 px-3 py-1.5 font-medium text-gray-700 hover:bg-gray-100">Login</a>
                    <a href="#" class="rounded-md border border-blue-600 px-3 py-1.5 font-medium text-blue-600 hover:bg-blue-600 hover:text-white">Register</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-8">
        @yield('content')
    </main>
</body>
</html>
