@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <a href="{{ route('admin.certificates') }}" class="text-blue-400 text-sm font-bold hover:text-blue-300 transition-all">&larr; Back to List</a>
    <h1 class="text-4xl font-bold mt-4">Add New <span class="text-blue-500">Certificate</span></h1>
</div>

<div class="glass p-10 rounded-[2.5rem] max-w-3xl">
    <form action="{{ route('admin.certificates.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        <div class="space-y-2">
            <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Certificate Title</label>
            <input type="text" name="title" required placeholder="Contoh: BNSP Manajemen Risiko" class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 text-white focus:border-purple-600 outline-none transition-all">
        </div>

        <div class="space-y-2">
            <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Issued By</label>
            <input type="text" name="issued_by" required placeholder="Contoh: Badan Nasional Sertifikasi Profesi" class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 text-white focus:border-purple-600 outline-none transition-all">
        </div>

        <div class="space-y-2">
            <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Certificate Image (Optional)</label>
            <input type="file" name="image" class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 text-white focus:border-purple-600 outline-none transition-all">
            <p class="text-[10px] text-slate-500">Maksimal 2MB. Gambar sertifikat (opsional).</p>
        </div>

        <button type="submit" class="w-full py-5 bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl font-bold text-white shadow-xl shadow-purple-500/20 hover:scale-[1.02] transition-all">
            Save Certificate ✨
        </button>
    </form>
</div>
@endsection
