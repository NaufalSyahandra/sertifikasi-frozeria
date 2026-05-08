@extends('layouts.app')

@section('content')

    <!-- HEADER -->
    <div class="flex items-center justify-between mb-8">

        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Dashboard
            </h1>

            <p class="text-gray-500 mt-1">
                Monitoring stok barang Frozeria.
            </p>
        </div>

        <a href="{{ route('items.create') }}"
           class="bg-gray-900 hover:bg-black text-white px-5 py-3 rounded-xl transition text-sm font-medium shadow-sm">
            + Tambah Barang
        </a>

    </div>

    <!-- STATS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">

        <!-- TOTAL -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">

            <p class="text-sm text-gray-500 mb-2">
                Total Barang
            </p>

            <h2 class="text-3xl font-bold text-gray-900">
                {{ $totalItems }}
            </h2>

        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-green-100">

            <p class="text-sm text-green-600 mb-2">
                Total Kategori
            </p>

            <h2 class="text-3xl font-bold text-green-600">
                {{ $totalCategories }}
            </h2>

        </div>

        <!-- LOW STOCK -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-yellow-100">

            <p class="text-sm text-yellow-600 mb-2">
                Stok Menipis
            </p>

            <h2 class="text-3xl font-bold text-yellow-600">
                {{ $lowStock }}
            </h2>

        </div>

        <!-- OUT STOCK -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-red-100">

            <p class="text-sm text-red-600 mb-2">
                Stok Habis
            </p>

            <h2 class="text-3xl font-bold text-red-600">
                {{ $outStock }}
            </h2>

        </div>

    </div>

    <!-- FILTER -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">

        <form
            id="filterForm"
            class="grid grid-cols-1 md:grid-cols-2 gap-4"
        >

            <!-- SEARCH -->
            <input
                type="text"
                id="searchInput"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari barang..."
                class="border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gray-900"
            >

            <!-- CATEGORY -->
            <select
                id="categorySelect"
                name="category"
                class="border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gray-900"
            >

                <option value="">
                    Semua kategori
                </option>

                @foreach($categories as $c)

                    <option
                        value="{{ $c->id }}"
                        {{ request('category') == $c->id ? 'selected' : '' }}
                    >
                        {{ $c->name }}
                    </option>

                @endforeach

            </select>

        </form>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">

        <table class="w-full min-w-[1000px]">

            <!-- HEAD -->
            <thead class="bg-gray-50 text-gray-600 text-sm">

            <tr>

                <th class="text-left px-6 py-4">
                    Barang
                </th>

                <th class="text-left px-6 py-4">
                    Kategori
                </th>

                <th class="text-left px-6 py-4">
                    Stok
                </th>

                <th class="text-left px-6 py-4">
                    Harga
                </th>

                <th class="text-left px-6 py-4">
                    Aksi
                </th>

            </tr>

            </thead>

            <!-- BODY -->
            <tbody>

            @forelse($items as $item)

                <tr class="border-t border-gray-100 hover:bg-gray-50 transition">

                    <!-- BARANG -->
                    <td class="px-6 py-4">

                        <div class="flex items-center gap-4">

                            @if($item->image)

                                <img
                                    src="{{ asset('storage/'.$item->image) }}"
                                    class="w-14 h-14 rounded-xl object-cover"
                                >

                            @else

                                <div class="w-14 h-14 rounded-xl bg-gray-100"></div>

                            @endif

                            <div>

                                <p class="font-semibold text-gray-900">
                                    {{ $item->name }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    {{ $item->location }}
                                </p>

                            </div>

                        </div>

                    </td>

                    <!-- KATEGORI -->
                    <td class="px-6 py-4 text-gray-700">

                        {{ ($item->category)->name }}

                    </td>

                    <!-- STOK -->
                    <td class="px-6 py-4">

                        @if($item->stock == 0)

                            <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm font-medium">
                            Habis
                        </span>

                        @elseif($item->stock < $item->min_stock)

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $item->stock }} stok
                        </span>

                        @else

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $item->stock }} stok
                        </span>

                        @endif

                    </td>

                    <!-- HARGA -->
                    <td class="px-6 py-4 font-medium text-gray-800">

                        Rp {{ number_format($item->price_sell,0,',','.') }}

                    </td>

                    <!-- AKSI -->
                    <td class="px-6 py-4">

                        <div class="flex items-center gap-2">

                            <!-- DETAIL -->
                            <a href="{{ route('items.show', $item->id) }}"
                               class="px-3 py-2 rounded-lg border border-gray-200 hover:bg-gray-100 text-sm transition">
                                Detail
                            </a>

                            <!-- EDIT -->
                            <a href="{{ route('items.edit', $item->id) }}"
                               class="px-3 py-2 rounded-lg bg-gray-900 text-white text-sm hover:bg-black transition">
                                Edit
                            </a>

                            <!-- DELETE -->
                            <form
                                method="POST"
                                action="{{ route('items.destroy', $item->id) }}"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="button"
                                    onclick="openDeleteModal('{{ route('items.destroy', $item->id) }}')"
                                    class="px-3 py-2 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 text-sm transition"
                                >
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5"
                        class="text-center py-10 text-gray-400">

                        Belum ada data barang.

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
            {{ $items->firstItem() }}
        </span>-
            <span class="font-semibold text-gray-900">
            {{ $items->lastItem() }}
        </span>

            dari

            <span class="font-semibold text-gray-900">
            {{ $items->total() }}
        </span>

            barang

        </p>

        <!-- PAGINATION -->
        <div class="flex items-center gap-2">

            {{-- PREVIOUS --}}
            @if ($items->onFirstPage())

                <span class="w-11 h-11 rounded-xl border border-gray-200 flex items-center justify-center text-gray-300 cursor-not-allowed">
                ←
            </span>

            @else

                <a href="{{ $items->previousPageUrl() }}"
                   class="w-11 h-11 rounded-xl border border-gray-200 flex items-center justify-center hover:bg-gray-100 transition">
                    ←
                </a>

            @endif

            {{-- PAGES --}}
            @foreach ($items->getUrlRange(1, $items->lastPage()) as $page => $url)

                @if ($page == $items->currentPage())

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
            @if ($items->hasMorePages())

                <a href="{{ $items->nextPageUrl() }}"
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

        const searchInput = document.getElementById('searchInput');
        const categorySelect = document.getElementById('categorySelect');

        let typingTimer;

        // AUTO SEARCH SAAT NGETIK
        searchInput.addEventListener('keyup', function(){

            clearTimeout(typingTimer);

            typingTimer = setTimeout(() => {

                document.getElementById('filterForm').submit();

            }, 400);

        });

        // AUTO FILTER CATEGORY
        categorySelect.addEventListener('change', function(){

            document.getElementById('filterForm').submit();

        });

    </script>
@endsection
