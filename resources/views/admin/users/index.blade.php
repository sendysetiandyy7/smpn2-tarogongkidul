@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('header_title', 'Kelola Pengguna Administrator & Hak Akses')

@section('content')

    <div class="space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Manajemen Pengguna Administrator</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola akun administrator sekolah dan penetapan role-based access control (RBAC).</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-xs transition-colors">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                <span>Tambah Administrator Baru</span>
            </a>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="p-4">Pengguna</th>
                            <th class="p-4">Hak Akses / Role</th>
                            <th class="p-4">No. Telepon</th>
                            <th class="p-4">Status Akun</th>
                            <th class="p-4">Terdaftar</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($users as $u)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200/80 text-[#1a6a90] font-bold flex items-center justify-center text-xs shrink-0">
                                            {{ strtoupper(substr($u->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900 text-sm">
                                                {{ $u->name }}
                                                @if($u->id === auth()->id())
                                                    <span class="text-[11px] text-[#1a6a90] font-semibold">(Anda)</span>
                                                @endif
                                            </div>
                                            <div class="text-[11px] text-slate-400">{{ $u->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="text-xs font-bold {{ ($u->role && $u->role->slug === 'super_admin') ? 'text-[#1a6a90]' : 'text-slate-700' }}">
                                        {{ $u->role->name ?? 'Admin' }}
                                    </span>
                                </td>
                                <td class="p-4">{{ $u->phone ?? '-' }}</td>
                                <td class="p-4 whitespace-nowrap">
                                    @if($u->is_active)
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            <span>Aktif</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            <span>Nonaktif</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 whitespace-nowrap">{{ $u->created_at->format('d/m/Y') }}</td>
                                <td class="p-4 text-right space-x-2.5 whitespace-nowrap">
                                    <a href="{{ route('admin.users.edit', $u->id) }}" class="text-[#1a6a90] hover:text-[#145270] font-bold">Sunting</a>
                                    @if($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" class="inline" onsubmit="return confirm('Hapus/nonaktifkan akun administrator ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        </div>

    </div>

@endsection
