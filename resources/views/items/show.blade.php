@extends('layouts.app')

@section('content')

    <div class="max-w-6xl mx-auto">

        <!-- HEADER -->
        <div class="flex items-center justify-between mb-8">

            <div>

                <h1 class="text-3xl font-bold text-gray-900">
                    Detail Barang
                </h1>

                <p class="text-gray-500 mt-1">
                    Informasi lengkap barang Frozeria.
                </p>

            </div>

            <a href="/"
               class="border border-gray-200 px-4 py-2 rounded-xl hover:bg-gray-100 transition">
                ← Kembali
            </a>

        </div>

        <!-- CARD -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="grid grid-cols-1 lg:grid-cols-2">

                <!-- IMAGE -->
                <div class="p-8 border-b lg:border-b-0 lg:border-r border-gray-100">

                    @if($item->image)

                        <img
                            src="{{ asset('storage/'.$item->image) }}"
                            class="w-full h-[450px] object-cover rounded-2xl"
                        >

                    @else

                        <div class="w-full h-[450px] bg-gray-100 rounded-2xl flex items-center justify-center text-gray-400">
                            Tidak ada foto
                        </div>

                    @endif

                </div>

                <!-- CONTENT -->
                <div class="p-8">

                    <!-- TITLE -->
                    <div class="mb-8">

                        <div class="flex items-start justify-between gap-4">

                            <div>

                                <h2 class="text-3xl font-bold text-gray-900 mb-2">
                                    {{ $item->name }}
                                </h2>

                                <p class="text-gray-500">
                                    {{ $item->category->name }}
                                </p>

                            </div>

                            <!-- STOCK -->
                            <div>

                                @if($item->stock == 0)

                                    <span class="bg-red-100 text-red-600 px-4 py-2 rounded-full text-sm font-medium">
                                    Stok Habis
                                </span>

                                @elseif($item->stock < $item->min_stock)

                                    <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-medium">
                                    Stok Menipis
                                </span>

                                @else

                                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">
                                    Tersedia
                                </span>

                                @endif

                            </div>

                        </div>

                    </div>

                    <!-- INFO -->
                    <div class="grid grid-cols-2 gap-5 mb-8">

                        <!-- STOCK -->
                        <div class="bg-gray-50 rounded-2xl p-5">

                            <p class="text-sm text-gray-500 mb-2">
                                Jumlah Stok
                            </p>

                            <h3 class="text-2xl font-bold text-gray-900">
                                {{ $item->stock }}
                            </h3>

                        </div>

                        <!-- MIN STOCK -->
                        <div class="bg-gray-50 rounded-2xl p-5">

                            <p class="text-sm text-gray-500 mb-2">
                                Stok Minimum
                            </p>

                            <h3 class="text-2xl font-bold text-gray-900">
                                {{ $item->min_stock }}
                            </h3>

                        </div>

                        <!-- BUY -->
                        <div class="bg-gray-50 rounded-2xl p-5">

                            <p class="text-sm text-gray-500 mb-2">
                                Harga Beli
                            </p>

                            <h3 class="text-2xl font-bold text-gray-900">
                                Rp {{ number_format($item->price_buy,0,',','.') }}
                            </h3>

                        </div>

                        <!-- SELL -->
                        <div class="bg-gray-50 rounded-2xl p-5">

                            <p class="text-sm text-gray-500 mb-2">
                                Harga Jual
                            </p>

                            <h3 class="text-2xl font-bold text-gray-900">
                                Rp {{ number_format($item->price_sell,0,',','.') }}
                            </h3>

                        </div>

                    </div>

                    <!-- DETAIL -->
                    <div class="space-y-5 border-t border-gray-100 pt-6">

                        <!-- UNIT -->
                        <div class="flex items-start justify-between gap-5">

                            <p class="text-gray-500">
                                Satuan
                            </p>

                            <p class="font-semibold text-gray-900">
                                {{ $item->unit }}
                            </p>

                        </div>

                        <!-- WEIGHT -->
                        <div class="flex items-start justify-between gap-5">

                            <p class="text-gray-500">
                                Berat / Ukuran
                            </p>

                            <p class="font-semibold text-gray-900">
                                {{ $item->weight }}
                            </p>

                        </div>

                        <!-- LOCATION -->
                        <div class="flex items-start justify-between gap-5">

                            <p class="text-gray-500">
                                Lokasi Simpan
                            </p>

                            <p class="font-semibold text-gray-900">
                                {{ $item->location }}
                            </p>

                        </div>

                        <!-- CREATED -->
                        <div class="flex items-start justify-between gap-5">

                            <p class="text-gray-500">
                                Dibuat
                            </p>

                            <p class="font-semibold text-gray-900">
                                {{ $item->created_at->format('d M Y') }}
                            </p>

                        </div>

                    </div>

                    <!-- DESCRIPTION -->
                    <div class="mt-8 border-t border-gray-100 pt-6">

                        <h3 class="font-semibold text-gray-900 mb-3">
                            Deskripsi
                        </h3>

                        <p class="text-gray-600 leading-relaxed">
                            {{ $item->description }}
                        </p>

                    </div>

                    <!-- BUTTON -->
                    <div class="flex gap-3 mt-8">

                        <!-- EDIT -->
                        <a href="{{ route('items.edit', $item->id) }}"
                           class="bg-gray-900 hover:bg-black text-white px-5 py-3 rounded-xl transition">
                            Edit Barang
                        </a>

                        <!-- DELETE -->
                        <button
                            type="button"
                            onclick="openDeleteModal('{{ route('items.destroy', $item->id) }}')"
                            class="border border-red-200 text-red-600 hover:bg-red-50 px-5 py-3 rounded-xl transition"
                        >
                            Hapus Barang
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
