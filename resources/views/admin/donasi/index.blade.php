@extends('layouts.app')
@section('title', 'Kelola Donasi - Admin PLC')

@section('content')
<section class="min-h-screen bg-[#F9FCFA] py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-[#123524]">Verifikasi Donasi</h2>
                <p class="text-gray-500">Kelola dan verifikasi donasi masuk dari publik.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 font-medium">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-sm border border-green-50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead class="bg-green-50/50">
                        <tr class="text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-green-100">
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Donatur</th>
                            <th class="px-6 py-4">Tipe / Nominal</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Bukti</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-50">
                        @forelse($donasis ?? [] as $donasi)
                        <tr class="hover:bg-green-50/20 transition">
                            <td class="px-6 py-4 text-gray-500">{{ $donasi->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-[#123524]">{{ $donasi->nama_donatur }}</p>
                                <p class="text-xs text-gray-400">{{ $donasi->email ?? $donasi->no_hp }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if($donasi->tipe_donasi == 'uang')
                                    <span class="font-bold text-green-600">Rp {{ number_format($donasi->jumlah, 0, ',', '.') }}</span>
                                    <p class="text-xs text-gray-400">{{ ucfirst($donasi->metode_pembayaran) }}</p>
                                @else
                                    <span class="font-bold text-blue-600">{{ $donasi->jumlah_barang }} {{ $donasi->satuan_barang }}</span>
                                    <p class="text-xs text-gray-400">{{ $donasi->nama_barang }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($donasi->status == 'verified')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Verified</span>
                                @elseif($donasi->status == 'rejected')
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">Rejected</span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($donasi->bukti_transfer)
                                    <a href="{{ asset($donasi->bukti_transfer) }}" target="_blank" class="text-blue-500 hover:underline text-xs font-bold"><i class="bi bi-image"></i> Lihat</a>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($donasi->status == 'pending')
                                    <div class="flex justify-center gap-2">
                                        <form action="{{ route('admin.donasi.verify', $donasi->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="bg-[#123524] hover:bg-[#0a1f15] text-white px-3 py-1.5 rounded-lg text-xs font-bold transition">Verify</button>
                                        </form>
                                        <form action="{{ route('admin.donasi.reject', $donasi->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 px-3 py-1.5 rounded-lg text-xs font-bold transition">Reject</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-gray-300 text-xs italic">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">Belum ada data donasi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-6 border-t border-gray-50">
                {{ $donasis->links() ?? '' }}
            </div>
        </div>
    </div>
</section>
@endsection