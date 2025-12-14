@extends('layouts.user')

@section('content')
<div class="max-w-6xl mx-auto bg-white shadow-lg rounded-2xl p-6 md:p-8">
    <h1 class="text-2xl md:text-3xl font-bold text-purple-800 mb-6 flex items-center">
        🏠 <span class="ml-2">Dashboard Pengguna</span>
    </h1>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-purple-100 border-l-4 border-purple-600 p-4 rounded-xl shadow">
            <p class="text-gray-600 font-semibold">Total Peminjaman</p>
            <h2 id="user-total-peminjaman" class="text-3xl font-bold text-purple-700">{{ $totalPeminjaman }}</h2>
        </div>
        <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded-xl shadow">
            <p class="text-gray-600 font-semibold">Sedang Dipinjam</p>
            <h2 id="user-sedang-dipinjam" class="text-3xl font-bold text-yellow-600">{{ $sedangDipinjam }}</h2>
        </div>
        <div class="bg-green-100 border-l-4 border-green-600 p-4 rounded-xl shadow">
            <p class="text-gray-600 font-semibold">Sudah Dikembalikan</p>
            <h2 id="user-sudah-dikembalikan" class="text-3xl font-bold text-green-700">{{ $sudahDikembalikan }}</h2>
        </div>
    </div>

    <!-- Tombol ke halaman peminjaman -->
    <div class="flex justify-end mb-6">
        <a href="{{ route('user.peminjaman.index') }}"
           class="px-5 py-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-lg shadow transition">
            📦 Lihat Peminjaman
        </a>
    </div>

    <!-- Daftar Barang -->
    <h2 class="text-xl font-semibold text-purple-800 mb-4 flex items-center">
        💼 <span class="ml-2">Daftar Barang yang Tersedia</span>
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @forelse ($barangTersedia as $item)
            @php
                $available = max(0, ($item->jumlah ?? 0) - ($item->jumlah_rusak ?? 0) - ($item->jumlah_diperbaiki ?? 0));
            @endphp
            <div class="bg-gradient-to-br from-white to-purple-50 p-5 rounded-2xl shadow hover:shadow-lg transition transform hover:-translate-y-1">
                
                <!-- Foto Barang -->
                <div class="w-full h-40 mb-4 rounded-xl overflow-hidden border border-purple-100 bg-gray-50 flex items-center justify-center">
                    @if($item->foto_barang)
                        <img src="{{ asset('storage/' . $item->foto_barang) }}" 
                             alt="{{ $item->nama_barang }}" 
                             class="w-full h-full object-cover">
                    @else
                        <span class="text-gray-400 text-sm italic">Tidak ada foto</span>
                    @endif
                </div>

                <!-- Info Barang -->
                <h3 class="text-lg font-bold text-purple-700 mb-2 text-center">{{ $item->nama_barang }}</h3>
                <p class="text-sm text-gray-600 mb-1">Kode: <span class="font-medium">{{ $item->kode_barang }}</span></p>
                <p class="text-sm text-gray-600 mb-1">Kategori: <span class="font-medium">{{ $item->kategori ?? '-' }}</span></p>
                <p class="text-sm text-gray-600 mb-1">Jumlah Total: <span class="font-medium">{{ $item->jumlah ?? 0 }}</span></p>
                <p class="text-sm text-gray-600 mb-3">Ready: <span class="font-medium text-green-700" data-barang-ready="{{ $item->id }}">{{ $available }}</span> unit</p>

                <div class="flex justify-between items-center">
                    <span class="inline-block bg-green-100 text-green-700 text-sm font-semibold px-3 py-1 rounded-full">
                        {{ ucfirst($item->status) }}
                    </span>
                    <a href="{{ route('user.peminjaman.create', ['barang_id' => $item->id]) }}"
                       class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-semibold transition">
                        📌 Pinjam
                    </a>
                </div>
            </div>
        @empty
            <p class="text-gray-500 italic">Tidak ada barang yang tersedia saat ini.</p>
        @endforelse
    </div>
</div>

{{-- small script to allow incoming admin approve responses to update user dashboard if the same page is open --}}
<script>
/* If server returns counts + barang info, earlier functions applyCounts/applyBarangUpdate can be reused.
   But since this file may be loaded separately, we provide small helpers similar to those in admin peminjaman view.
*/
function updateUserStatsFromAdmin(counts) {
    if (!counts) return;
    // if these counts correspond to peminjaman totals you'd want to map them appropriately
    // for safety, we only update user counters for 'sedang dipinjam' if present (depends on your counting logic)
    // Here we don't have direct mapping, so skip unless backend sends explicit fields for user stats.
}
</script>
@endsection
