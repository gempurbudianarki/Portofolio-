@extends('admin.layouts.app')

@section('title', 'Proyek')
@section('heading', 'Proyek')

@section('content')
<div class="space-y-4">

    <div class="flex items-center justify-between">
        <p class="text-sm text-zinc-500">{{ $projects->count() }} proyek</p>
        <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-400 text-black font-semibold rounded-lg px-4 py-2 text-sm transition-all active:scale-[0.98]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Proyek
        </a>
    </div>

    <div class="border border-zinc-800 rounded-xl bg-zinc-900/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-800 text-left">
                        <th class="px-5 py-3 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Proyek</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Featured</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Urutan</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/50">
                    @forelse($projects as $project)
                        <tr class="hover:bg-zinc-800/30 transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if($project->thumbnail)
                                        <img src="{{ asset('storage/'.$project->thumbnail) }}" alt="" class="w-10 h-10 rounded-lg object-cover border border-zinc-700 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-zinc-800 border border-zinc-700 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-white font-medium truncate">{{ $project->title }}</p>
                                        <p class="text-xs text-zinc-500 truncate">{{ Str::limit($project->short_description ?? $project->description, 50) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-block text-[11px] bg-amber-500/10 text-amber-400 px-2 py-0.5 rounded-md border border-amber-500/20">{{ $project->category }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                @if($project->is_featured)
                                    <span class="text-amber-500 text-sm">&#9733;</span>
                                @else
                                    <span class="text-zinc-600">&#9733;</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-zinc-400">{{ $project->sort_order }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="p-2 text-zinc-500 hover:text-amber-400 hover:bg-amber-500/10 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Hapus proyek ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-zinc-500 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-colors" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-16 text-center text-zinc-600">Belum ada proyek.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
