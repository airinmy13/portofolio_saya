@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <a href="{{ route('admin.experiences') }}" class="text-purple-400 text-sm font-bold hover:text-purple-300 transition-all">&larr; Back to List</a>
    <h1 class="text-4xl font-bold mt-4">Edit <span class="text-purple-500">Experience</span></h1>
</div>

<div class="glass p-10 rounded-[2.5rem] max-w-3xl">
    <form action="{{ route('admin.experiences.update', $experience) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Title / Role</label>
                <input type="text" name="title" value="{{ $experience->title }}" required class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 text-white focus:border-purple-600 outline-none transition-all">
            </div>
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Company / Organization</label>
                <input type="text" name="company" value="{{ $experience->company }}" required class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 text-white focus:border-purple-600 outline-none transition-all">
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Period</label>
            <input type="text" name="period" value="{{ $experience->period }}" required class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 text-white focus:border-purple-600 outline-none transition-all">
        </div>

        <div class="space-y-2">
            <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Description</label>
            <textarea name="description" required rows="4" class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 text-white focus:border-purple-600 outline-none transition-all">{{ $experience->description }}</textarea>
        </div>

        <div class="space-y-2">
            <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Image (Current: {{ $experience->image ? 'Yes' : 'No' }})</label>
            @if($experience->image)
                <img src="{{ asset('storage/' . $experience->image) }}" class="w-32 h-32 object-cover rounded-xl mb-4">
            @endif
            <input type="file" name="image" class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 text-white focus:border-purple-600 outline-none transition-all">
        </div>

        <button type="submit" class="w-full py-5 bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl font-bold text-white shadow-xl shadow-purple-500/20 hover:scale-[1.02] transition-all">
            Update Experience ✨
        </button>
    </form>
</div>
@endsection
