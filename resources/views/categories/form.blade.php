@extends('layouts.app')

@section('content')

    <div class="max-w-3xl mx-auto">

        <!-- HEADER -->
        <div class="flex items-center justify-between mb-6">

            <div>

                <h1 class="text-3xl font-bold text-gray-900">

                    {{ $category->id ? 'Edit Kategori' : 'Tambah Kategori' }}

                </h1>

                <p class="text-gray-500 mt-1">
                    Kelola kategori barang Frozeria.
                </p>

            </div>

            <a href="/categories"
               class="border border-gray-200 px-4 py-2 rounded-xl hover:bg-gray-100 transition">
                ← Kembali
            </a>

        </div>

        <!-- CARD -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

            <form
                method="POST"
                action="{{ $category->id
                ? route('categories.update', $category->id)
                : route('categories.store') }}"
            >

                @csrf

                @if($category->id)
                    @method('PUT')
                @endif

                <!-- NAMA -->
                <div class="mb-5">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Kategori
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $category->name) }}"
                        class="border border-gray-200 rounded-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-gray-900"
                    >

                    @error('name')
                    <div class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </div>
                    @enderror

                </div>

                <!-- DESKRIPSI -->
                <div class="mb-5">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi
                    </label>

                    <textarea
                        name="description"
                        rows="5"
                        class="border border-gray-200 rounded-xl px-4 py-3 w-full focus:outline-none focus:ring-2 focus:ring-gray-900"
                    >{{ old('description', $category->description) }}</textarea>

                </div>

                <!-- BUTTON -->
                <div class="flex justify-end gap-3 mt-8">

                    <a href="/categories"
                       class="border border-gray-200 px-5 py-3 rounded-xl hover:bg-gray-100 transition">
                        Batal
                    </a>

                    <button
                        class="bg-gray-900 hover:bg-black text-white px-6 py-3 rounded-xl transition"
                    >
                        {{ $category->id ? 'Update Kategori' : 'Simpan Kategori' }}
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection
