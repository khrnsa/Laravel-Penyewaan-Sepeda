@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="font-semibold text-xl mb-6">Edit Jenis Sepeda</h2>

                    <form action="{{ route('jenis-sepeda.update', $jenisSepeda) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="nama" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nama</label>
                            <input type="text" id="nama" name="nama" 
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 @error('nama') border-red-500 @enderror"
                                   value="{{ old('nama', $jenisSepeda->nama) }}" required>
                            @error('nama')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi" rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $jenisSepeda->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="harga_per_hari" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Harga per Hari</label>
                            <input type="number" id="harga_per_hari" name="harga_per_hari" step="0.01"
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 @error('harga_per_hari') border-red-500 @enderror"
                                   value="{{ old('harga_per_hari', $jenisSepeda->harga_per_hari) }}" required>
                            @error('harga_per_hari')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update
                            </button>
                            <a href="{{ route('jenis-sepeda.index') }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
