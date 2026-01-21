@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-semibold text-xl">Daftar Penyewaan</h2>
                        <a href="{{ route('penyewaan.create') }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Sewa Sepeda Baru
                        </a>
                    </div>

                    @if ($message = Session::get('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ $message }}
                        </div>
                    @endif

                    @if ($message = Session::get('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            {{ $message }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 dark:text-gray-100 uppercase">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 dark:text-gray-100 uppercase">Sepeda</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 dark:text-gray-100 uppercase">Tgl Penyewaan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 dark:text-gray-100 uppercase">Tgl Pengembalian</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 dark:text-gray-100 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 dark:text-gray-100 uppercase">Total Bayar</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 dark:text-gray-100 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($penyewaans as $penyewaan)
                                    <tr class="border-b dark:border-gray-700">
                                        <td class="px-6 py-4">{{ ($penyewaans->currentPage() - 1) * $penyewaans->perPage() + $loop->iteration }}</td>
                                        <td class="px-6 py-4">{{ $penyewaan->sepeda->nomor_seri }} ({{ $penyewaan->sepeda->jenisSepeda->nama }})</td>
                                        <td class="px-6 py-4">{{ $penyewaan->tanggal_penyewaan->format('d/m/Y H:i') }}</td>
                                        <td class="px-6 py-4">{{ $penyewaan->tanggal_pengembalian?->format('d/m/Y H:i') ?? '-' }}</td>
                                        <td class="px-6 py-4">
                                            @if ($penyewaan->status === 'sedang_disewa')
                                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">Sedang Disewa</span>
                                            @else
                                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Sudah Dikembalikan</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $penyewaan->total_bayar ? 'Rp ' . number_format($penyewaan->total_bayar, 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($penyewaan->status === 'sedang_disewa')
                                                <a href="{{ route('penyewaan.editPengembalian', $penyewaan) }}" 
                                                   class="text-blue-600 hover:text-blue-900 mr-3">Kembalikan</a>
                                            @endif
                                            <form action="{{ route('penyewaan.destroy', $penyewaan) }}" 
                                                  method="POST" style="display:inline;" 
                                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $penyewaans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
