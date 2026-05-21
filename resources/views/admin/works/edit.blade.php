@extends('layouts.admin')

@section('content')
<div class="mb-12">
    <a href="{{ route('admin.works') }}" class="text-pink-400 text-sm font-bold hover:text-pink-300 transition-all">&larr; Back to List</a>
    <h1 class="text-4xl font-bold mt-4">Edit <span class="text-pink-500">Work</span></h1>
</div>

<div class="glass p-10 rounded-[2.5rem] max-w-3xl">
    <form action="{{ route('admin.works.update', $work) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')
        <div class="space-y-2">
            <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Project Title</label>
            <input type="text" name="title" value="{{ $work->title }}" required class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 text-white focus:border-purple-600 outline-none transition-all">
        </div>

        <div class="space-y-2">
            <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Project Link</label>
            <input type="url" name="link" value="{{ $work->link }}" class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 text-white focus:border-purple-600 outline-none transition-all">
        </div>

        <div class="space-y-2">
            <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Description</label>
            <textarea name="description" required rows="4" class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 text-white focus:border-purple-600 outline-none transition-all">{{ $work->description }}</textarea>
        </div>

        <div class="space-y-2">
            <label class="text-xs font-bold uppercase tracking-widest text-slate-500">Project Image (Current: {{ $work->image ? 'Yes' : 'No' }})</label>
            @if($work->image)
                <img src="{{ asset('storage/' . $work->image) }}" class="w-48 h-32 object-cover rounded-xl mb-4">
            @endif
            <input type="file" name="image" class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 text-white focus:border-purple-600 outline-none transition-all">
        </div>

        <button type="submit" class="w-full py-5 bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl font-bold text-white shadow-xl shadow-purple-500/20 hover:scale-[1.02] transition-all">
            Update Work ✨
        </button>
    </form>
</div>
@endsection
