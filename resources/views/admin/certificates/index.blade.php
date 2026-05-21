@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-12">
    <div>
        <h1 class="text-4xl font-bold mb-2">My <span class="text-blue-500">Certificates</span></h1>
        <p class="text-slate-400">Daftar sertifikat dan validasi keahlian.</p>
    </div>
    <a href="{{ route('admin.certificates.create') }}" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl font-bold text-white hover:scale-105 transition-all">
        + Add Certificate
    </a>
</div>

<div class="glass rounded-[2rem] overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-white/5 bg-white/5">
                <th class="p-6 text-xs font-bold uppercase tracking-widest text-slate-500">Certificate Name</th>
                <th class="p-6 text-xs font-bold uppercase tracking-widest text-slate-500">Issued By</th>
                <th class="p-6 text-xs font-bold uppercase tracking-widest text-slate-500 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($certificates as $cert)
            <tr class="hover:bg-white/5 transition-colors">
                <td class="p-6">
                    <div class="font-bold text-white text-lg">{{ $cert->title }}</div>
                </td>
                <td class="p-6 text-slate-400">
                    {{ $cert->issued_by }}
                </td>
                <td class="p-6 text-right">
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.certificates.edit', $cert) }}" class="p-2 hover:bg-white/10 rounded-lg transition-all" title="Edit">✏️</a>
                        <form action="{{ route('admin.certificates.destroy', $cert) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 hover:bg-red-500/10 rounded-lg transition-all" title="Delete">🗑️</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="p-20 text-center text-slate-500">Belum ada sertifikat yang ditambahkan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
