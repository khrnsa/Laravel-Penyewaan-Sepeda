@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="font-semibold text-xl mb-6">Sewa Sepeda Baru</h2>

                    @if ($message = Session::get('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            {{ $message }}
                        </div>
                    @endif

                    <form action="{{ route('penyewaan.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="sepeda_id" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Pilih Sepeda</label>
                            <select id="sepeda_id" name="sepeda_id" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 @error('sepeda_id') border-red-500 @enderror"
                                    required onchange="updateHarga()">
                                <option value="">-- Pilih Sepeda --</option>
                                @foreach ($sepedas as $sepeda)
                                    <option value="{{ $sepeda->id }}" data-harga="{{ $sepeda->jenisSepeda->harga_per_hari }}" 
                                            {{ old('sepeda_id') == $sepeda->id ? 'selected' : '' }}>
                                        {{ $sepeda->nomor_seri }} - {{ $sepeda->jenisSepeda->nama }} (Rp {{ number_format($sepeda->jenisSepeda->harga_per_hari, 0, ',', '.') }}/hari)
                                    </option>
                                @endforeach
                            </select>
                            @error('sepeda_id')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="tanggal_penyewaan" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Tanggal Penyewaan</label>
                            <input type="datetime-local" id="tanggal_penyewaan" name="tanggal_penyewaan" 
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring focus:ring-blue-500 @error('tanggal_penyewaan') border-red-500 @enderror"
                                   value="{{ old('tanggal_penyewaan') }}" required>
                            @error('tanggal_penyewaan')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4 p-4 bg-blue-50 dark:bg-blue-900 rounded">
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Harga per Hari</label>
                            <p id="harga-display" class="text-gray-900 dark:text-gray-100 text-lg">Rp -</p>
                        </div>

                        <div class="flex gap-3">
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Sewa Sekarang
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
        function updateHarga() {
            const select = document.getElementById('sepeda_id');
            const selectedOption = select.options[select.selectedIndex];
            const harga = selectedOption.getAttribute('data-harga');
            const display = document.getElementById('harga-display');
            
            if (harga) {
                display.textContent = 'Rp ' + parseInt(harga).toLocaleString('id-ID');
            } else {
                display.textContent = 'Rp -';
            }
        }
    </script>
@endsection
