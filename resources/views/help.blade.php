@extends('layouts.app')

@section('content')

    <div class="max-w-6xl mx-auto">

        <!-- HEADER -->
        <div class="mb-8">

            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                Bantuan
            </h1>

            <p class="text-gray-500">
                Panduan penggunaan sistem inventory Frozeria.
            </p>

        </div>

        <!-- CONTENT -->
        <div class="space-y-6">

            <!-- CARA TAMBAH -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                <h2 class="text-xl font-bold text-gray-900 mb-5">
                    Cara Menambah Barang
                </h2>

                <div class="space-y-4">

                    <div class="flex items-start gap-4">

                        <div class="w-8 h-8 rounded-xl bg-gray-900 text-white flex items-center justify-center text-sm font-semibold">
                            1
                        </div>

                        <p class="text-gray-600 leading-relaxed">
                            Klik tombol
                            <span class="font-semibold text-gray-900">
                            + Tambah Barang
                        </span>
                            pada halaman dashboard.
                        </p>

                    </div>

                    <div class="flex items-start gap-4">

                        <div class="w-8 h-8 rounded-xl bg-gray-900 text-white flex items-center justify-center text-sm font-semibold">
                            2
                        </div>

                        <p class="text-gray-600 leading-relaxed">
                            Isi seluruh data barang seperti nama, kategori, stok,
                            harga beli, harga jual, lokasi penyimpanan,
                            dan upload foto barang.
                        </p>

                    </div>

                    <div class="flex items-start gap-4">

                        <div class="w-8 h-8 rounded-xl bg-gray-900 text-white flex items-center justify-center text-sm font-semibold">
                            3
                        </div>

                        <p class="text-gray-600 leading-relaxed">
                            Klik tombol
                            <span class="font-semibold text-gray-900">
                            Simpan Barang
                        </span>
                            untuk menyimpan data.
                        </p>

                    </div>

                </div>

            </div>

            <!-- UPDATE STOCK -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                <h2 class="text-xl font-bold text-gray-900 mb-5">
                    Cara Mengubah Data Barang
                </h2>

                <div class="space-y-4">

                    <div class="flex items-start gap-4">

                        <div class="w-8 h-8 rounded-xl bg-gray-900 text-white flex items-center justify-center text-sm font-semibold">
                            1
                        </div>

                        <p class="text-gray-600 leading-relaxed">
                            Cari barang menggunakan fitur pencarian
                            pada dashboard.
                        </p>

                    </div>

                    <div class="flex items-start gap-4">

                        <div class="w-8 h-8 rounded-xl bg-gray-900 text-white flex items-center justify-center text-sm font-semibold">
                            2
                        </div>

                        <p class="text-gray-600 leading-relaxed">
                            Klik tombol
                            <span class="font-semibold text-gray-900">
                            Edit
                        </span>
                            pada data barang yang ingin diubah.
                        </p>

                    </div>

                    <div class="flex items-start gap-4">

                        <div class="w-8 h-8 rounded-xl bg-gray-900 text-white flex items-center justify-center text-sm font-semibold">
                            3
                        </div>

                        <p class="text-gray-600 leading-relaxed">
                            Ubah data sesuai kebutuhan lalu klik
                            <span class="font-semibold text-gray-900">
                            Update Barang.
                        </span>
                        </p>

                    </div>

                </div>

            </div>

            <!-- KATEGORI -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                <h2 class="text-xl font-bold text-gray-900 mb-5">
                    Cara Mengelola Kategori
                </h2>

                <div class="space-y-4">

                    <div class="flex items-start gap-4">

                        <div class="w-8 h-8 rounded-xl bg-gray-900 text-white flex items-center justify-center text-sm font-semibold">
                            1
                        </div>

                        <p class="text-gray-600 leading-relaxed">
                            Masuk ke halaman
                            <span class="font-semibold text-gray-900">
                            Kategori
                        </span>
                            melalui navbar.
                        </p>

                    </div>

                    <div class="flex items-start gap-4">

                        <div class="w-8 h-8 rounded-xl bg-gray-900 text-white flex items-center justify-center text-sm font-semibold">
                            2
                        </div>

                        <p class="text-gray-600 leading-relaxed">
                            Tambahkan kategori baru atau edit kategori
                            yang sudah ada.
                        </p>

                    </div>

                    <div class="flex items-start gap-4">

                        <div class="w-8 h-8 rounded-xl bg-gray-900 text-white flex items-center justify-center text-sm font-semibold">
                            3
                        </div>

                        <p class="text-gray-600 leading-relaxed">
                            Menghapus kategori tidak akan menghapus barang,
                            tetapi barang menjadi tidak memiliki kategori.
                        </p>

                    </div>

                </div>

            </div>

            <!-- INFO -->
            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5">

                <p class="text-blue-700 leading-relaxed">

                    Pastikan data stok dan harga selalu diperbarui secara berkala
                    agar monitoring inventory tetap akurat.

                </p>

            </div>

            <!-- PROFILE -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                <h2 class="text-xl font-bold text-gray-900 mb-6">
                    Informasi Pengembang
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- NAMA -->
                    <div>

                        <p class="text-sm text-gray-500 mb-1">
                            Nama
                        </p>

                        <p class="font-semibold text-gray-900">
                            Mohammad Naufal Syahandra
                        </p>

                    </div>

                    <!-- NIM -->
                    <div>

                        <p class="text-sm text-gray-500 mb-1">
                            NIM
                        </p>

                        <p class="font-semibold text-gray-900">
                            2241720189
                        </p>

                    </div>

                    <!-- KELAS -->
                    <div>

                        <p class="text-sm text-gray-500 mb-1">
                            Kelas
                        </p>

                        <p class="font-semibold text-gray-900">
                            TI-4H
                        </p>

                    </div>

                    <!-- ALAMAT -->
                    <div>

                        <p class="text-sm text-gray-500 mb-1">
                            Alamat
                        </p>

                        <p class="font-semibold text-gray-900">
                            Jl Berlian No.16 PPS, Suci, Gresik
                        </p>

                    </div>

                    <!-- TELEPON -->
                    <div>

                        <p class="text-sm text-gray-500 mb-1">
                            Nomor Telepon
                        </p>

                        <p class="font-semibold text-gray-900">
                            0895332358600
                        </p>

                    </div>

                    <!-- EMAIL -->
                    <div>

                        <p class="text-sm text-gray-500 mb-1">
                            Email
                        </p>

                        <p class="font-semibold text-gray-900">
                            naufalsyahandraa@gmail.com
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
