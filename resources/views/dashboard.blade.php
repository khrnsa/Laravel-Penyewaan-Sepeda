@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- ================= ADMIN DASHBOARD ================= --}}
        @if(auth()->user()->role === 'admin')

            {{-- Statistik Admin --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">

                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold">Jenis Sepeda</h3>
                    <p class="text-3xl font-bold text-blue-600 mt-2">
                        {{ \App\Models\JenisSepeda::count() }}
                    </p>
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold">Total Sepeda</h3>
                    <p class="text-3xl font-bold text-green-600 mt-2">
                        {{ \App\Models\Sepeda::count() }}
                    </p>
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold">Tersedia</h3>
                    <p class="text-3xl font-bold text-emerald-600 mt-2">
                        {{ \App\Models\Sepeda::where('status','tersedia')->count() }}
                    </p>
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold">Sedang Disewa</h3>
                    <p class="text-3xl font-bold text-orange-600 mt-2">
                        {{ \App\Models\Sepeda::where('status','disewa')->count() }}
                    </p>
                </div>

            </div>

            {{-- Menu Admin --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Menu Admin</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('jenis-sepeda.index') }}" class="p-4 border rounded hover:bg-gray-50">
                        📋 Kelola Jenis Sepeda
                    </a>
                    <a href="{{ route('sepeda.index') }}" class="p-4 border rounded hover:bg-gray-50">
                        🚲 Kelola Sepeda
                    </a>
                    <a href="{{ route('penyewaan.index') }}" class="p-4 border rounded hover:bg-gray-50">
                        💰 Kelola Penyewaan
                    </a>
                </div>
            </div>

        {{-- ================= USER DASHBOARD ================= --}}
        @else

            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h3 class="text-xl font-semibold">
                    Selamat Datang, {{ auth()->user()->name }} 👋
                </h3>
                <p class="text-gray-600 mt-2">
                    Berikut aktivitas penyewaan kamu
                </p>
            </div>
            

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold">Tersedia</h3>
                    <p class="text-3xl font-bold text-emerald-600 mt-2">
                        {{ \App\Models\Sepeda::where('status','tersedia')->count() }}
                    </p>
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold">Sedang Disewa</h3>
                    <p class="text-3xl font-bold text-orange-600 mt-2">
                        {{ \App\Models\Sepeda::where('status','disewa')->count() }}
                    </p>
                </div>


                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold">📋 Riwayat Penyewaan</h3>
                    <a href="{{ route('penyewaan.history') }}"
                       class="inline-block mt-4 text-blue-600 hover:underline">
                        Lihat Riwayat →
                    </a>
                </div>
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold">💰 Penyewaan</h3>
                    <a href="{{ route('penyewaan.index') }}" class="inline-block mt-4 text-blue-600 hover:underline">
                        
                           Kelola penyewaan dan pengembalian
                        </a>
                </div>

            </div>

        @endif

    </div>
</div>
@endsection
