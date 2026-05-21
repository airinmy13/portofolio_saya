@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <h1 class="text-4xl font-bold mb-2">Welcome Back, <span class="text-purple-500">Admin</span></h1>
    <p class="text-slate-400">Kelola konten portofolio Anda di sini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="glass p-8 rounded-[2rem] hover:border-purple-500/30 transition-all group">
        <div class="text-4xl mb-4">💼</div>
        <h3 class="text-slate-400 font-bold uppercase tracking-widest text-xs mb-2">Experiences</h3>
        <div class="text-5xl font-bold text-white">{{ $experienceCount }}</div>
        <a href="{{ route('admin.experiences') }}" class="mt-6 inline-block text-purple-400 font-bold hover:text-purple-300">Manage &rarr;</a>
    </div>

    <div class="glass p-8 rounded-[2rem] hover:border-pink-500/30 transition-all group">
        <div class="text-4xl mb-4">🚀</div>
        <h3 class="text-slate-400 font-bold uppercase tracking-widest text-xs mb-2">Selected Works</h3>
        <div class="text-5xl font-bold text-white">{{ $workCount }}</div>
        <a href="{{ route('admin.works') }}" class="mt-6 inline-block text-pink-400 font-bold hover:text-pink-300">Manage &rarr;</a>
    </div>

    <div class="glass p-8 rounded-[2rem] hover:border-blue-500/30 transition-all group">
        <div class="text-4xl mb-4">📜</div>
        <h3 class="text-slate-400 font-bold uppercase tracking-widest text-xs mb-2">Certifications</h3>
        <div class="text-5xl font-bold text-white">{{ $certificateCount }}</div>
        <a href="{{ route('admin.certificates') }}" class="mt-6 inline-block text-blue-400 font-bold hover:text-blue-300">Manage &rarr;</a>
    </div>
</div>
@endsection
