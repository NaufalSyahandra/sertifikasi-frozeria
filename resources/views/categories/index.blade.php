@extends('layouts.app')

@section('content')

    <!-- HEADER -->
    <div class="flex items-center justify-between mb-8">

        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Kategori
            </h1>

            <p class="text-gray-500 mt-1">
                Kelola kategori barang Frozeria.
            </p>
        </div>

        <a href="{{ route('categories.create') }}"
           class="bg-gray-900 hover:bg-black text-white px-5 py-3 rounded-xl transition text-sm font-medium shadow-sm">
            + Tambah Kategori
        </a>

    </div>

    <!-- SEARCH -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">

        <form id="categorySearchForm">

            <input
                type="text"
                id="categorySearchInput"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kategori..."
                class="border border-gray-200 rounded-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-gray-900"
            >

        </form>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-50 text-gray-600 text-sm">

            <tr>
                <th class="text-left px-6 py-4">Kategori</th>
                <th class="text-left px-6 py-4">Jumlah Barang</th>
                <th class="text-left px-6 py-4">Dibuat</th>
                <th class="text-left px-6 py-4">Aksi</th>
            </tr>

            </thead>

            <tbody>

            @forelse($categories as $category)

                <tr class="border-t border-gray-100 hover:bg-gray-50 transition">

                    <td class="px-6 py-4">

                        <div>
                            <p class="font-semibold text-gray-900">
                                {{ $category->name }}
                            </p>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $category->description }}
                            </p>
                        </div>

                    </td>

                    <td class="px-6 py-4 text-gray-700">
                        {{ $category->items_count }} barang
                    </td>

                    <td class="px-6 py-4 text-gray-500">
                        {{ $category->created_at->format('d M Y') }}
                    </td>

                    <td class="px-6 py-4">

                        <div class="flex gap-2">

                            <a href="{{ route('categories.edit', $category->id) }}"
                               class="px-3 py-2 rounded-lg bg-gray-900 text-white text-sm hover:bg-black">
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="{{ route('categories.destroy', $category->id) }}">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="button"
                                    onclick="openDeleteModal('{{ route('categories.destroy', $category->id) }}')"
                                    class="px-3 py-2 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 text-sm">
                                    Hapus
                                </button>
                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4"
                        class="text-center py-10 text-gray-400">

                        Belum ada kategori.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="flex items-center justify-between mt-6">

        <!-- INFO -->
        <p class="text-sm text-gray-500">

            Menampilkan
            <span class="font-semibold text-gray-900">
            {{ $categories->firstItem() }}
        </span>-
            <span class="font-semibold text-gray-900">
            {{ $categories->lastItem() }}
        </span>

            dari

            <span class="font-semibold text-gray-900">
            {{ $categories->total() }}
        </span>

            barang

        </p>

        <!-- PAGINATION -->
        <div class="flex items-center gap-2">

            {{-- PREVIOUS --}}
            @if ($categories->onFirstPage())

                <span class="w-11 h-11 rounded-xl border border-gray-200 flex items-center justify-center text-gray-300 cursor-not-allowed">
                ←
            </span>

            @else

                <a href="{{ $categories->previousPageUrl() }}"
                   class="w-11 h-11 rounded-xl border border-gray-200 flex items-center justify-center hover:bg-gray-100 transition">
                    ←
                </a>

            @endif

            {{-- PAGES --}}
            @foreach ($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)

                @if ($page == $categories->currentPage())

                    <span class="w-11 h-11 rounded-xl bg-gray-900 text-white flex items-center justify-center font-medium shadow-sm">
                    {{ $page }}
                </span>

                @else

                    <a href="{{ $url }}"
                       class="w-11 h-11 rounded-xl border bg-white border-gray-200 flex items-center justify-center hover:bg-gray-100 transition">
                        {{ $page }}
                    </a>

                @endif

            @endforeach

            {{-- NEXT --}}
            @if ($categories->hasMorePages())

                <a href="{{ $categories->nextPageUrl() }}"
                   class="w-11 h-11 rounded-xl border bg-white border-gray-200 flex items-center justify-center hover:bg-gray-100 transition">
                    →
                </a>

            @else

                <span class="w-11 h-11 rounded-xl border bg-white border-gray-200 flex items-center justify-center text-gray-300 cursor-not-allowed">
                →
            </span>

            @endif

        </div>

    </div>
    <script>

        const categorySearchInput = document.getElementById('categorySearchInput');

        let categoryTypingTimer;

        categorySearchInput.addEventListener('keyup', function(){

            clearTimeout(categoryTypingTimer);

            categoryTypingTimer = setTimeout(() => {

                document.getElementById('categorySearchForm')
                    .submit();

            }, 400);

        });

    </script>
@endsection
