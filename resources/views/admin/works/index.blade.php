@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-12">
    <div>
        <h1 class="text-4xl font-bold mb-2">Selected <span class="text-pink-500">Works</span></h1>
        <p class="text-slate-400">Daftar proyek digital yang ingin ditampilkan.</p>
    </div>
    <a href="{{ route('admin.works.create') }}" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl font-bold text-white hover:scale-105 transition-all">
        + Add Work
    </a>
</div>

<div class="glass rounded-[2rem] overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-white/5 bg-white/5">
                <th class="p-6 text-xs font-bold uppercase tracking-widest text-slate-500">Title</th>
                <th class="p-6 text-xs font-bold uppercase tracking-widest text-slate-500">Link</th>
                <th class="p-6 text-xs font-bold uppercase tracking-widest text-slate-500 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($works as $work)
            <tr class="hover:bg-white/5 transition-colors">
                <td class="p-6">
                    <div class="font-bold text-white text-lg">{{ $work->title }}</div>
                </td>
                <td class="p-6 text-slate-400">
                    <a href="{{ $work->link }}" target="_blank" class="text-pink-400 hover:underline">{{ $work->link ?? '-' }}</a>
                </td>
                <td class="p-6 text-right">
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.works.edit', $work) }}" class="p-2 hover:bg-white/10 rounded-lg transition-all" title="Edit">✏️</a>
                        <form action="{{ route('admin.works.destroy', $work) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 hover:bg-red-500/10 rounded-lg transition-all" title="Delete">🗑️</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="p-20 text-center text-slate-500">Belum ada proyek yang ditambahkan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
