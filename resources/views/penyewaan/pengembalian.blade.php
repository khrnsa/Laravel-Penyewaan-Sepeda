@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="font-semibold text-xl mb-6">Pengembalian Sepeda</h2>

                    <div class="bg-blue-50 dark:bg-blue-900 p-4 rounded mb-6">
                        <h3 class="font-semibold mb-3">Informasi Penyewaan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Sepeda</p>
                                <p class="font-semibold">{{ $penyewaan->sepeda->nomor_seri }} - {{ $penyewaan->sepeda->jenisSepeda->nama }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Tanggal Penyewaan</p>
                                <p class="font-semibold">{{ $penyewaan->tanggal_penyewaan->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Harga per Hari</p>
                                <p class="font-semibold">Rp {{ number_format($penyewaan->harga_per_hari, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('penyewaan.updatePengembalian', $penyewaan) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="tanggal_pengembalian" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Tanggal Pengembalian</label>
                            <input type="datetime-local" id="tanggal_pengembalian" name="tanggal_pengembalian" 
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 @error('tanggal_pengembalian') border-red-500 @enderror"
                                   value="{{ old('tanggal_pengembalian', now()->format('Y-m-d\TH:i')) }}" required>
                            @error('tanggal_pengembalian')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4 p-4 bg-green-50 dark:bg-green-900 rounded">
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Estimasi Total Bayar</p>
                            <p id="estimasi-bayar" class="text-2xl font-bold text-green-600 dark:text-green-400">Rp -</p>
                            <p id="estimasi-hari" class="text-sm text-gray-600 dark:text-gray-400 mt-2">- hari</p>
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" 
                                    class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Kembalikan Sepeda
                            </button>
                            <a href="{{ route('penyewaan.index') }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const hargaPerHari = {{ $penyewaan->harga_per_hari }};
        const tanggalPenyewaan = new Date('{{ $penyewaan->tanggal_penyewaan->format("Y-m-d\TH:i") }}');

        document.getElementById('tanggal_pengembalian').addEventListener('change', function() {
            const tanggalPengembalian = new Date(this.value);
            
            if (tanggalPengembalian < tanggalPenyewaan) {
                alert('Tanggal pengembalian harus setelah tanggal penyewaan');
                this.value = '';
                document.getElementById('estimasi-bayar').textContent = 'Rp -';
                document.getElementById('estimasi-hari').textContent = '- hari';
                return;
            }

            const diffMs = tanggalPengembalian - tanggalPenyewaan;
            const diffDays = Math.ceil(diffMs / (1000 * 60 * 60 * 24));
            const totalBayar = hargaPerHari * Math.max(diffDays, 1);

            document.getElementById('estimasi-bayar').textContent = 'Rp ' + totalBayar.toLocaleString('id-ID');
            document.getElementById('estimasi-hari').textContent = diffDays + ' hari';
        });

        // Trigger on page load
        document.getElementById('tanggal_pengembalian').dispatchEvent(new Event('change'));
    </script>
@endsection
