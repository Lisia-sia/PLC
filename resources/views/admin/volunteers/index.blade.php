@extends('layouts.app')
@section('title', 'Kelola Relawan - Admin PLC')

@section('content')
<section class="min-h-screen bg-[#F9FCFA] py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-[#123524]">Approval Relawan</h2>
                <p class="text-gray-500">Seleksi pendaftaran relawan untuk program kerja.</p>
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
                            <th class="px-6 py-4">Nama & Kontak</th>
                            <th class="px-6 py-4">Program / Keahlian</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-50">
                        @forelse($volunteers ?? [] as $volunteer)
                        <tr class="hover:bg-green-50/20 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-[#123524]">{{ $volunteer->nama_lengkap }}</p>
                                <p class="text-xs text-gray-400">{{ $volunteer->email }} • {{ $volunteer->no_hp }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-green-700">{{ $volunteer->program ? $volunteer->program->nama_program : 'Relawan Umum' }}</p>
                                <p class="text-xs text-gray-400">Skill: {{ $volunteer->keahlian ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if($volunteer->status == 'approved')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Approved</span>
                                @elseif($volunteer->status == 'rejected')
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">Rejected</span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($volunteer->status == 'pending')
                                    <div class="flex justify-center gap-2">
                                        <form action="{{ route('admin.volunteers.approve', $volunteer->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="bg-[#123524] hover:bg-[#0a1f15] text-white px-3 py-1.5 rounded-lg text-xs font-bold transition">Approve</button>
                                        </form>
                                        <form action="{{ route('admin.volunteers.reject', $volunteer->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 px-3 py-1.5 rounded-lg text-xs font-bold transition">Reject</button>
                                        </form>
                                    </div>
                                @else
                                    <form action="{{ route('admin.volunteers.destroy', $volunteer->id) }}" method="POST" onsubmit="return confirm('Hapus data relawan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold"><i class="bi bi-trash3"></i> Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">Belum ada pendaftar relawan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-6 border-t border-gray-50">
                {{ $volunteers->links() ?? '' }}
            </div>
        </div>
    </div>
</section>
@endsection