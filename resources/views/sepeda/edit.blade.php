@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="font-semibold text-xl mb-6">Edit Sepeda</h2>

                    <form action="{{ route('sepeda.update', $sepeda) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="nomor_seri" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nomor Seri</label>
                            <input type="text" id="nomor_seri" name="nomor_seri" 
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 @error('nomor_seri') border-red-500 @enderror"
                                   value="{{ old('nomor_seri', $sepeda->nomor_seri) }}" required>
                            @error('nomor_seri')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="jenis_sepeda_id" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Jenis Sepeda</label>
                            <select id="jenis_sepeda_id" name="jenis_sepeda_id" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 @error('jenis_sepeda_id') border-red-500 @enderror"
                                    required>
                                <option value="">-- Pilih Jenis Sepeda --</option>
                                @foreach ($jenisSepedas as $jenisSepeda)
                                    <option value="{{ $jenisSepeda->id }}" {{ old('jenis_sepeda_id', $sepeda->jenis_sepeda_id) == $jenisSepeda->id ? 'selected' : '' }}>
                                        {{ $jenisSepeda->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('jenis_sepeda_id')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="status" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Status</label>
                            <select id="status" name="status" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 @error('status') border-red-500 @enderror"
                                    required>
                                <option value="tersedia" {{ old('status', $sepeda->status) === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="disewa" {{ old('status', $sepeda->status) === 'disewa' ? 'selected' : '' }}>Disewa</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update
                            </button>
                            <a href="{{ route('sepeda.index') }}" 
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
