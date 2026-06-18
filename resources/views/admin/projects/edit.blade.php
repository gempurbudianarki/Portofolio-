@extends('admin.layouts.app')

@section('title', 'Edit Proyek')
@section('heading', 'Edit Proyek')

@section('content')
<div class="max-w-3xl">

    <div class="border border-zinc-800 rounded-2xl bg-zinc-900/50 p-6 sm:p-8">
        <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-2">Judul *</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                @error('title')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-2">Deskripsi Singkat</label>
                <input type="text" name="short_description" value="{{ old('short_description', $project->short_description) }}" placeholder="Ringkasan proyek..." class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                @error('short_description')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-2">Deskripsi *</label>
                <textarea name="description" rows="5" required placeholder="Deskripsi lengkap proyek..." class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors resize-none">{{ old('description', $project->description) }}</textarea>
                @error('description')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Kategori *</label>
                    <select name="category" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                        <option value="">Pilih kategori</option>
                        <option value="web" {{ old('category', $project->category) === 'web' ? 'selected' : '' }}>Web</option>
                        <option value="cybersecurity" {{ old('category', $project->category) === 'cybersecurity' ? 'selected' : '' }}>Cybersecurity</option>
                        <option value="mobile" {{ old('category', $project->category) === 'mobile' ? 'selected' : '' }}>Mobile</option>
                        <option value="bugbounty" {{ old('category', $project->category) === 'bugbounty' ? 'selected' : '' }}>Bug Bounty</option>
                        <option value="other" {{ old('category', $project->category) === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('category')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Tags</label>
                    <input type="text" name="tags" value="{{ old('tags', is_array($project->tags) ? implode(', ', $project->tags) : $project->tags) }}" placeholder="laravel, tailwind, vue (pisah koma)" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('tags')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Live URL</label>
                    <input type="url" name="live_url" value="{{ old('live_url', $project->live_url) }}" placeholder="https://..." class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('live_url')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Repo URL</label>
                    <input type="url" name="repo_url" value="{{ old('repo_url', $project->repo_url) }}" placeholder="https://github.com/..." class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('repo_url')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order) }}" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('sort_order')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-end pb-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }} class="w-4 h-4 rounded border-zinc-700 bg-zinc-800 text-amber-500 focus:ring-amber-500/20">
                        <span class="text-sm text-zinc-400">Featured Project</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-2">Thumbnail</label>
                @if($project->thumbnail)
                    <div class="mb-3">
                        <img src="{{ asset('storage/'.$project->thumbnail) }}" alt="Thumbnail" class="w-32 h-20 rounded-lg object-cover border border-zinc-700">
                    </div>
                @endif
                <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-zinc-400 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-zinc-800 file:text-zinc-300 hover:file:bg-zinc-700 file:cursor-pointer">
                @error('thumbnail')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800">
                <a href="{{ route('admin.projects.index') }}" class="px-5 py-2.5 border border-zinc-700 text-zinc-400 hover:text-white hover:border-zinc-600 rounded-lg text-sm font-medium transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-black font-semibold rounded-lg text-sm transition-all active:scale-[0.98]">
                    Simpan Proyek
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
