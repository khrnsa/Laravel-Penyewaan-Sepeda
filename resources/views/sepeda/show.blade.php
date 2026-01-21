@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="font-semibold text-xl mb-6">Detail Sepeda</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nomor Seri</label>
                            <p class="text-gray-900 dark:text-gray-100">{{ $sepeda->nomor_seri }}</p>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Jenis Sepeda</label>
                            <p class="text-gray-900 dark:text-gray-100">{{ $sepeda->jenisSepeda->nama }}</p>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Status</label>
                            <p class="text-gray-900 dark:text-gray-100">
                                @if ($sepeda->status === 'tersedia')
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Tersedia</span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">Disewa</span>
                                @endif
                            </p>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Harga per Hari</label>
                            <p class="text-gray-900 dark:text-gray-100">Rp {{ number_format($sepeda->jenisSepeda->harga_per_hari, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="mt-6 flex gap-3">
                        <a href="{{ route('sepeda.edit', $sepeda) }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Edit
                        </a>
                        <a href="{{ route('sepeda.index') }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
