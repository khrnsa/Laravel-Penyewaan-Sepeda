@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="font-semibold text-xl mb-6">Detail Penyewaan</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Admin</label>
                            <p class="text-gray-900 dark:text-gray-100">{{ $penyewaan->user->name }}</p>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Sepeda</label>
                            <p class="text-gray-900 dark:text-gray-100">{{ $penyewaan->sepeda->nomor_seri }} - {{ $penyewaan->sepeda->jenisSepeda->nama }}</p>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Tanggal Penyewaan</label>
                            <p class="text-gray-900 dark:text-gray-100">{{ $penyewaan->tanggal_penyewaan->format('d/m/Y H:i') }}</p>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Tanggal Pengembalian</label>
                            <p class="text-gray-900 dark:text-gray-100">{{ $penyewaan->tanggal_pengembalian?->format('d/m/Y H:i') ?? '-' }}</p>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Harga per Hari</label>
                            <p class="text-gray-900 dark:text-gray-100">Rp {{ number_format($penyewaan->harga_per_hari, 0, ',', '.') }}</p>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Jumlah Hari</label>
                            <p class="text-gray-900 dark:text-gray-100">{{ $penyewaan->jumlah_hari ?? '-' }} hari</p>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Total Bayar</label>
                            <p class="text-gray-900 dark:text-gray-100 font-bold">{{ $penyewaan->total_bayar ? 'Rp ' . number_format($penyewaan->total_bayar, 0, ',', '.') : '-' }}</p>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Status</label>
                            <p class="text-gray-900 dark:text-gray-100">
                                @if ($penyewaan->status === 'sedang_disewa')
                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">Sedang Disewa</span>
                                @else
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Sudah Dikembalikan</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 flex gap-3">
                        @if ($penyewaan->status === 'sedang_disewa')
                            <a href="{{ route('penyewaan.editPengembalian', $penyewaan) }}" 
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Kembalikan Sepeda
                            </a>
                        @endif
                        <a href="{{ route('penyewaan.index') }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
