
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-2xl font-bold mb-2">Tambah Rencana Kunjungan</h1>
    <p class="text-gray-600 mb-6">Masukkan tempat yang ingin kamu kunjungi.</p>

    <div class="bg-white rounded-xl shadow p-6">
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="judul" class="block font-medium mb-2">Nama Tempat</label>
                <input type="text" id="judul" name="judul"
                       value="{{ old('judul') }}"
                       class="w-full border rounded-lg p-3"
                       placeholder="Contoh: Pantai Lampuuk" required>
                @error('judul')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="kategori" class="block font-medium mb-2">Kategori</label>
                <select id="kategori" name="kategori"
                        class="w-full border rounded-lg p-3" required>
                    <option value="">Pilih kategori</option>
                    <option value="Wisata" @selected(old('kategori') == 'Wisata')>Wisata</option>
                    <option value="Kuliner" @selected(old('kategori') == 'Kuliner')>Kuliner</option>
                </select>
                @error('kategori')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="tanggal_kunjungan" class="block font-medium mb-2">Tanggal Kunjungan</label>
                <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan"
                       value="{{ old('tanggal_kunjungan') }}"
                       class="w-full border rounded-lg p-3">
                @error('tanggal_kunjungan')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="status" class="block font-medium mb-2">Status</label>
                <select id="status" name="status"
                        class="w-full border rounded-lg p-3" required>
                    <option value="Belum dikunjungi" @selected(old('status', 'Belum dikunjungi') == 'Belum dikunjungi')>Belum dikunjungi</option>
                    <option value="Selesai" @selected(old('status') == 'Selesai')>Selesai</option>
                </select>
                @error('status')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="catatan" class="block font-medium mb-2">Catatan (Opsional)</label>
                <textarea id="catatan" name="catatan" rows="4"
                          class="w-full border rounded-lg p-3"
                          placeholder="Tambahkan catatan...">{{ old('catatan') }}</textarea>
                @error('catatan')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                    Simpan Rencana
                </button>

                <a href="{{ route('tasks.index') }}"
                   class="border px-5 py-2 rounded-lg hover:bg-gray-100">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
