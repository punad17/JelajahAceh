@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold">Rencana Kunjungan Saya</h1>
            <p class="text-gray-600 mt-1">Atur tempat wisata dan kuliner yang ingin kamu kunjungi.</p>
        </div>

        <a href="{{ route('tasks.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Tambah Rencana
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if ($tasks->isEmpty())
        <div class="bg-white rounded-xl shadow p-8 text-center">
            <h2 class="text-lg font-semibold mb-2">Belum ada rencana kunjungan</h2>
            <p class="text-gray-600">Tambahkan tempat wisata atau kuliner yang ingin kamu kunjungi.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($tasks as $task)
                <div class="bg-white rounded-xl shadow p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold">{{ $task->judul }}</h2>
                            <p class="text-sm text-gray-500 mt-1">{{ $task->kategori }}</p>
                        </div>

                        <span class="text-sm px-3 py-1 rounded-full
                            {{ $task->status === 'Selesai' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $task->status }}
                        </span>
                    </div>

                    <p class="text-sm text-gray-600 mt-3">
                        Tanggal kunjungan:
                        {{ $task->tanggal_kunjungan?->format('d-m-Y') ?? 'Belum ditentukan' }}
                    </p>

                    @if ($task->catatan)
                        <p class="text-sm text-gray-600 mt-2">{{ $task->catatan }}</p>
                    @endif

                    <div class="flex gap-3 mt-5">
                        <a href="{{ route('tasks.edit', $task) }}"
                           class="text-blue-600 hover:underline">Edit</a>

                        <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus rencana ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
