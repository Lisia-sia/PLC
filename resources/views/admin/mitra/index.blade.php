@extends('layouts.app')
@section('title', 'Kelola Mitra - Admin PLC')

@section('content')
<section class="min-h-screen bg-[#F9FCFA] py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-[#123524]">Pengajuan Kemitraan</h2>
                <p class="text-gray-500">Review proposal kerjasama dari Instansi/Perusahaan.</p>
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
                            <th class="px-6 py-4">Instansi</th>
                            <th class="px-6 py-4">Kontak Person</th>
                            <th class="px-6 py-4">Bidang</th>
                            <th class="px-6 py-4">Proposal</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-50">
                        @forelse($mitras ?? [] as $mitra)
                        <tr class="hover:bg-green-50/20 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-[#123524]">{{ $mitra->nama_instansi }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-700">{{ $mitra->nama_penanggung_jawab }}</p>
                                <p class="text-xs text-gray-400">{{ $mitra->email }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-lg text-xs font-bold border border-blue-100">{{ $mitra->bidang_kerjasama }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.mitra.download', $mitra->id) }}" class="text-green-600 hover:text-green-800 font-bold text-xs"><i class="bi bi-file-earmark-pdf"></i> Unduh PDF</a>
                            </td>
                            <td class="px-6 py-4">
                                @if($mitra->status == 'approved')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Approved</span>
                                @elseif($mitra->status == 'rejected')
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">Rejected</span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($mitra->status == 'pending')
                                    <div class="flex justify-center gap-2">
                                        <form action="{{ route('admin.mitra.approve', $mitra->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="bg-[#123524] hover:bg-[#0a1f15] text-white px-3 py-1.5 rounded-lg text-xs font-bold transition">Approve</button>
                                        </form>
                                        <form action="{{ route('admin.mitra.reject', $mitra->id) }}" method="POST">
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
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">Belum ada pengajuan kemitraan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-6 border-t border-gray-50">
                {{ $mitras->links() ?? '' }}
            </div>
        </div>
    </div>
</section>
@endsection