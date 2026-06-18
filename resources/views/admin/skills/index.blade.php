@extends('admin.layouts.app')

@section('title', 'Skill')
@section('heading', 'Skill')

@section('content')
<div class="space-y-4">

    <div class="flex items-center justify-between">
        @php $totalSkills = 0; foreach($skills as $cat => $items) { $totalSkills += count($items); } @endphp
        <p class="text-sm text-zinc-500">{{ $totalSkills }} skill dalam {{ count($skills) }} kategori</p>
        <a href="{{ route('admin.skills.create') }}" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-400 text-black font-semibold rounded-lg px-4 py-2 text-sm transition-all active:scale-[0.98]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Skill
        </a>
    </div>

    @forelse($skills as $category => $categorySkills)
    <div class="border border-zinc-800 rounded-xl bg-zinc-900/50 overflow-hidden">
        <div class="px-5 py-3 border-b border-zinc-800 bg-zinc-900/80">
            <h3 class="text-sm font-semibold text-amber-400 flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                {{ $category }}
                <span class="text-[11px] text-zinc-600 font-normal">({{ count($categorySkills) }})</span>
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-800/50 text-left">
                        <th class="px-5 py-2.5 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Nama</th>
                        <th class="px-5 py-2.5 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Proficiency</th>
                        <th class="px-5 py-2.5 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Icon</th>
                        <th class="px-5 py-2.5 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Urutan</th>
                        <th class="px-5 py-2.5 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/30">
                    @foreach($categorySkills as $skill)
                        <tr class="hover:bg-zinc-800/30 transition-colors">
                            <td class="px-5 py-3">{{ $skill->name }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-1.5 bg-zinc-800 rounded-full overflow-hidden max-w-[120px]">
                                        <div class="h-full rounded-full bg-gradient-to-r from-amber-500 to-amber-400" style="width: {{ $skill->proficiency }}%"></div>
                                    </div>
                                    <span class="text-[11px] text-zinc-500 font-mono">{{ $skill->proficiency }}%</span>
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                @if($skill->icon_class)
                                    <span class="text-xs font-mono text-zinc-500 bg-zinc-800 px-2 py-0.5 rounded">{{ $skill->icon_class }}</span>
                                @else
                                    <span class="text-zinc-700">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-zinc-400">{{ $skill->sort_order }}</td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.skills.edit', $skill) }}" class="p-2 text-zinc-500 hover:text-amber-400 hover:bg-amber-500/10 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Hapus skill ini?')" class="inline">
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
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @empty
    <div class="border border-zinc-800 rounded-xl bg-zinc-900/50">
        <div class="px-5 py-16 text-center text-zinc-600">Belum ada skill.</div>
    </div>
    @endforelse

</div>
@endsection
