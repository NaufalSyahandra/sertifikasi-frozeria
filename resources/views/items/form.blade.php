@extends('layouts.app')

@section('content')

    <div class="max-w-5xl mx-auto">

        <!-- HEADER -->
        <div class="flex items-center justify-between mb-6">

            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    {{ $item->id ? 'Edit Barang' : 'Tambah Barang' }}
                </h1>

                <p class="text-gray-500 mt-1">
                    Kelola data stok barang Frozeria.
                </p>
            </div>

            <a href="/"
               class="border border-gray-200 px-4 py-2 rounded-xl hover:bg-gray-100 transition">
                ← Kembali
            </a>

        </div>

        <!-- CARD -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

            <form
                method="POST"
                action="{{ $item->id
                ? route('items.update', $item->id)
                : route('items.store') }}"
                enctype="multipart/form-data"
            >

                @csrf

                @if($item->id)
                    @method('PUT')
                @endif

                <!-- FOTO -->
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Foto Barang
                    </label>

                    <label
                        for="image"
                        class="border-2 border-dashed border-gray-300 rounded-2xl p-8 flex flex-col items-center justify-center text-center cursor-pointer hover:border-gray-900 hover:bg-gray-50 transition"
                    >

                        <!-- PREVIEW -->
                        <img
                            id="previewImage"
                            src="{{ $item->image ? asset('storage/'.$item->image) : '' }}"
                            class="w-32 h-32 object-cover rounded-2xl mb-4 {{ $item->image ? '' : 'hidden' }}"
                        >

                        <!-- ICON -->
                        <div
                            id="uploadIcon"
                            class="{{ $item->image ? 'hidden' : '' }}"
                        >

                            <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-8 h-8 text-gray-500"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M7 16a4 4 0 01-.88-7.903A5 5 0 0115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>

                                </svg>

                            </div>

                            <p class="text-gray-700 font-medium mb-1">
                                Klik untuk upload foto
                            </p>

                            <p class="text-sm text-gray-400">
                                PNG, JPG, JPEG maksimal 2MB
                            </p>

                        </div>

                        <input
                            type="file"
                            name="image"
                            id="image"
                            accept="image/*"
                            class="hidden"
                        >

                    </label>

                </div>

                <!-- GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- NAMA -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Barang
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $item->name) }}"
                            class="border border-gray-200 rounded-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-gray-900"
                        >

                        @error('name')
                        <div class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </div>
                        @enderror

                    </div>

                    <!-- KATEGORI -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Kategori
                        </label>

                        <select
                            name="category_id"
                            class="border border-gray-200 rounded-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-gray-900"
                        >

                            <option value="">Pilih kategori</option>

                            @foreach($categories as $c)

                                <option
                                    value="{{ $c->id }}"
                                    {{ old('category_id', $item->category_id) == $c->id ? 'selected' : '' }}
                                >
                                    {{ $c->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('category_id')
                        <div class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </div>
                        @enderror

                    </div>

                    <!-- STOCK -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Jumlah Stock
                        </label>

                        <input
                            type="number"
                            name="stock"
                            value="{{ old('stock', $item->stock) }}"
                            class="border border-gray-200 rounded-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-gray-900"
                        >

                    </div>

                    <!-- MIN STOCK -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Stock Minimum
                        </label>

                        <input
                            type="number"
                            name="min_stock"
                            value="20"
                            readonly
                            class="border border-gray-200 bg-gray-100 text-gray-500 rounded-xl px-4 py-3 w-full cursor-not-allowed"
                        >

                        <p class="text-xs text-gray-400 mt-2">
                            Stock minimum ditentukan otomatis oleh sistem.
                        </p>

                    </div>

                    <!-- SATUAN -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Satuan
                        </label>

                        <input
                            type="text"
                            name="unit"
                            value="{{ old('unit', $item->unit) }}"
                            placeholder="pcs / box / pack"
                            class="border border-gray-200 rounded-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-gray-900"
                        >

                    </div>

                    <!-- BERAT -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Berat / Ukuran
                        </label>

                        <input
                            type="text"
                            name="weight"
                            value="{{ old('weight', $item->weight) }}"
                            placeholder="500 gram"
                            class="border border-gray-200 rounded-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-gray-900"
                        >

                    </div>

                    <!-- HARGA BELI -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Harga Beli
                        </label>

                        <input
                            type="number"
                            name="price_buy"
                            value="{{ old('price_buy', $item->price_buy) }}"
                            class="border border-gray-200 rounded-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-gray-900"
                        >

                    </div>

                    <!-- HARGA JUAL -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Harga Jual
                        </label>

                        <input
                            type="number"
                            name="price_sell"
                            value="{{ old('price_sell', $item->price_sell) }}"
                            class="border border-gray-200 rounded-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-gray-900"
                        >

                    </div>

                    <!-- LOKASI -->
                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Lokasi Simpan
                        </label>

                        <input
                            type="text"
                            name="location"
                            value="{{ old('location', $item->location) }}"
                            placeholder="Rak A-1"
                            class="border border-gray-200 rounded-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-gray-900"
                        >

                    </div>

                    <!-- DESKRIPSI -->
                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            rows="5"
                            class="border border-gray-200 rounded-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-gray-900"
                        >{{ old('description', $item->description) }}</textarea>

                    </div>

                </div>

                <!-- BUTTON -->
                <div class="flex justify-end gap-3 mt-8">

                    <a href="/"
                       class="border border-gray-200 px-5 py-3 rounded-xl hover:bg-gray-100 transition">
                        Batal
                    </a>

                    <button
                        class="bg-gray-900 hover:bg-black text-white px-6 py-3 rounded-xl transition"
                    >
                        {{ $item->id ? 'Update Barang' : 'Simpan Barang' }}
                    </button>

                </div>

            </form>

        </div>

    </div>
    <script>

        const imageInput = document.getElementById('image');
        const previewImage = document.getElementById('previewImage');
        const uploadIcon = document.getElementById('uploadIcon');

        imageInput.addEventListener('change', function(e){

            const file = e.target.files[0];

            if(file){

                previewImage.src = URL.createObjectURL(file);

                previewImage.classList.remove('hidden');

                uploadIcon.classList.add('hidden');

            }

        });

    </script>
@endsection
