<!DOCTYPE html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Home - My App</title>
<!-- Tailwind CDN for quick styling; replace with your app build if you prefer -->
<script src="https://cdn.tailwindcss.com"></script>
@livewireStyles
</head>
<body class="min-h-screen bg-gray-50">
<!-- Mobile menu button -->
<div class="md:hidden">
<button id="mobileMenuButton" class="inline-flex items-center justify-center p-2 rounded-md focus:outline-none">
<svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
</svg>
</button>
</div>
</div>
</div>
</div>


<!-- Mobile menu, show/hide with JS -->
<div>
    <nav class="bg-gray-800 text-white px-6 py-4 flex justify-between items-center">
        <div class="flex space-x-4">
            <a href="/" class="hover:text-gray-300">Home</a>
            <a href="/about" class="hover:text-gray-300">About</a>
            <a href="/contact" class="hover:text-gray-300">Contact</a>
        </div>
        <div class="flex space-x-4">
            <a href="/login" class="bg-blue-600 px-4 py-2 rounded hover:bg-blue-500">Log In</a>
            <a href="/register" class="bg-green-600 px-4 py-2 rounded hover:bg-green-500">Sign Up</a>
        </div>
    </nav>

    <main class="p-6">
        {{-- Blank body for now --}}
    </main>
</div>

@include('livewire.navbar')


<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
{{-- Body left intentionally blank per request --}}
</main>


@livewireScripts


<script>
// Simple mobile menu toggle
document.getElementById('mobileMenuButton').addEventListener('click', function () {
var menu = document.getElementById('mobileMenu');
menu.classList.toggle('hidden');
});
</script>
</body>
</html>