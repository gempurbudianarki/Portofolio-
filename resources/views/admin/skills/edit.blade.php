@extends('admin.layouts.app')

@section('title', 'Edit Skill')
@section('heading', 'Edit Skill')

@section('content')
<div class="max-w-2xl">

    <div class="border border-zinc-800 rounded-2xl bg-zinc-900/50 p-6 sm:p-8">
        <form action="{{ route('admin.skills.update', $skill) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Nama *</label>
                    <input type="text" name="name" value="{{ old('name', $skill->name) }}" required placeholder="Laravel" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('name')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Kategori *</label>
                    <input type="text" name="category" value="{{ old('category', $skill->category) }}" required placeholder="Backend, Frontend, Tools..." class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('category')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-2">
                    Proficiency: <span class="text-amber-400 font-bold" id="proficiency-value">{{ old('proficiency', $skill->proficiency) }}%</span>
                </label>
                <input type="range" name="proficiency" min="1" max="100" value="{{ old('proficiency', $skill->proficiency) }}"
                    oninput="document.getElementById('proficiency-value').textContent = this.value + '%'"
                    class="w-full h-2 bg-zinc-800 rounded-full appearance-none cursor-pointer accent-amber-500 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-5 [&::-webkit-slider-thumb]:h-5 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-amber-500 [&::-webkit-slider-thumb]:cursor-pointer">
                @error('proficiency')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Icon Class</label>
                    <input type="text" name="icon_class" value="{{ old('icon_class', $skill->icon_class) }}" placeholder="devicon-laravel" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('icon_class')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Color</label>
                    <input type="text" name="color" value="{{ old('color', $skill->color) }}" placeholder="#ff2d20" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('color')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $skill->sort_order) }}" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('sort_order')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800">
                <a href="{{ route('admin.skills.index') }}" class="px-5 py-2.5 border border-zinc-700 text-zinc-400 hover:text-white hover:border-zinc-600 rounded-lg text-sm font-medium transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-black font-semibold rounded-lg text-sm transition-all active:scale-[0.98]">
                    Simpan Skill
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
