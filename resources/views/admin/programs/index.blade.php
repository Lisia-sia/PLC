@extends('layouts.app')
@section('title', 'Kelola Program - Admin PLC')

@section('content')
<section class="min-h-screen bg-[#F9FCFA] py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-[#123524]">Kelola Program</h2>
                <p class="text-gray-500">Daftar program kerja dan kegiatan komunitas.</p>
            </div>
            <a href="{{ route('admin.programs.create') ?? '#' }}" class="bg-[#123524] hover:bg-[#0a1f15] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg transition">+ Tambah Program</a>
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
                            <th class="px-6 py-4">Program</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Relawan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-50">
                        @forelse($programs ?? [] as $program)
                        <tr class="hover:bg-green-50/20 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-[#123524]">{{ $program->nama_program }}</p>
                                <p class="text-xs text-gray-400"><i class="bi bi-geo-alt"></i> {{ $program->lokasi ?? 'Lokasi TBD' }}</p>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ \Carbon\Carbon::parse($program->tanggal_mulai)->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-lg text-xs font-bold border border-gray-200">
                                    {{ $program->terdaftar_relawan ?? 0 }} / {{ $program->target_relawan ?? 0 }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($program->status == 'aktif')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold uppercase">Aktif</span>
                                @else
                                    <span class="bg-gray-100 text-gray-500 px-3 py-1 rounded-full text-xs font-bold uppercase">{{ $program->status }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-3">
                                    <a href="#" class="text-blue-500 hover:text-blue-700"><i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('admin.programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Yakin hapus program ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada program yang ditambahkan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-6 border-t border-gray-50">
                {{ $programs->links() ?? '' }}
            </div>
        </div>
    </div>
</section>
@endsection