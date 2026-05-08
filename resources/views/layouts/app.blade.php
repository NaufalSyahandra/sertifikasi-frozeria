<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frozeria Stock</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex items-center justify-between h-16">

            <!-- LEFT -->
            <div class="flex items-center gap-10">

                <a href="/" class="text-xl font-bold tracking-tight text-gray-900">
                    Frozeria
                </a>

                <div class="flex items-center gap-2 text-sm font-medium">

                    <a href="/"
                       class="px-4 py-2 rounded-lg transition hover:bg-gray-100 {{ request()->is('/') ? 'bg-gray-900 text-white' : 'text-gray-700' }}">
                        Dashboard
                    </a>

                    <a href="/categories"
                       class="px-4 py-2 rounded-lg transition hover:bg-gray-100 {{ request()->is('categories*') ? 'bg-gray-900 text-white' : 'text-gray-700' }}">
                        Kategori
                    </a>

                    <a href="/help"
                       class="px-4 py-2 rounded-lg transition hover:bg-gray-100 {{ request()->is('help') ? 'bg-gray-900 text-white' : 'text-gray-700' }}">
                        Bantuan
                    </a>

                </div>
            </div>

            <!-- RIGHT -->
            <div>
                <div
                    class="w-10 h-10 rounded-full bg-gray-900 text-white flex items-center justify-center font-semibold">
                    N
                </div>
            </div>

        </div>

    </div>
</nav>

<!-- CONTENT -->
<main class="max-w-7xl mx-auto p-6">

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-5">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</main>
<!-- DELETE MODAL -->
<div
    id="deleteModal"
    class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50"
>

    <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl">

        <!-- ICON -->
        <div class="w-14 h-14 rounded-2xl bg-red-50 flex items-center justify-center mb-5">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-7 h-7 text-red-500"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>

            </svg>

        </div>

        <!-- TITLE -->
        <h2 class="text-2xl font-bold text-gray-900 mb-2">
            Hapus Data?
        </h2>

        <!-- DESC -->
        <p class="text-gray-500 leading-relaxed mb-6">

            Data ini akan dihapus permanen dari sistem
            dan tidak dapat dikembalikan lagi.

        </p>

        <!-- BUTTON -->
        <div class="flex justify-end gap-3">

            <button
                onclick="closeDeleteModal()"
                class="px-5 py-3 rounded-xl border border-gray-200 hover:bg-gray-100 transition"
            >
                Batal
            </button>

            <form id="deleteForm" method="POST">

                @csrf
                @method('DELETE')

                <button
                    class="bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-xl transition"
                >
                    Ya, Hapus
                </button>

            </form>

        </div>

    </div>

</div>
<script>

    function openDeleteModal(url) {

        document.getElementById('deleteModal')
            .classList.remove('hidden');

        document.getElementById('deleteModal')
            .classList.add('flex');

        document.getElementById('deleteForm')
            .action = url;
    }

    function closeDeleteModal() {

        document.getElementById('deleteModal')
            .classList.add('hidden');

        document.getElementById('deleteModal')
            .classList.remove('flex');
    }

</script>
</body>
</html>

