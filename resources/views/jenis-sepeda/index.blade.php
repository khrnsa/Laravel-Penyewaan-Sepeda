@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-semibold text-xl">Daftar Jenis Sepeda</h2>
                        <a href="{{ route('jenis-sepeda.create') }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Tambah Jenis Sepeda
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
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 dark:text-gray-100 uppercase">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 dark:text-gray-100 uppercase">Deskripsi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 dark:text-gray-100 uppercase">Harga/Hari</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 dark:text-gray-100 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jenisSepedas as $jenisSepeda)
                                    <tr class="border-b dark:border-gray-700">
                                        <td class="px-6 py-4">{{ ($jenisSepedas->currentPage() - 1) * $jenisSepedas->perPage() + $loop->iteration }}</td>
                                        <td class="px-6 py-4">{{ $jenisSepeda->nama }}</td>
                                        <td class="px-6 py-4">{{ Str::limit($jenisSepeda->deskripsi, 50) }}</td>
                                        <td class="px-6 py-4">Rp {{ number_format($jenisSepeda->harga_per_hari, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('jenis-sepeda.edit', $jenisSepeda) }}" 
                                               class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                            <form action="{{ route('jenis-sepeda.destroy', $jenisSepeda) }}" 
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
                        {{ $jenisSepedas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
