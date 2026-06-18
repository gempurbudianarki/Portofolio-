@extends('admin.layouts.app')

@section('title', 'Pesan')
@section('heading', 'Pesan')

@section('content')
<div class="space-y-4">

    <div>
        <p class="text-sm text-zinc-500">{{ $contacts->total() }} pesan</p>
    </div>

    <div class="border border-zinc-800 rounded-xl bg-zinc-900/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-800 text-left">
                        <th class="px-5 py-3 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider w-8"></th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Nama</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Email</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Subjek</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-5 py-3 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/50">
                    @forelse($contacts as $contact)
                        <tr class="hover:bg-zinc-800/30 transition-colors {{ !$contact->is_read ? 'bg-amber-500/[0.02]' : '' }}">
                            <td class="px-5 py-3.5">
                                <span class="inline-block w-2 h-2 rounded-full {{ $contact->is_read ? 'bg-zinc-600' : 'bg-amber-500' }}" title="{{ $contact->is_read ? 'Dibaca' : 'Belum dibaca' }}"></span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="text-white {{ !$contact->is_read ? 'font-semibold' : '' }}">{{ $contact->name }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="text-zinc-400">{{ $contact->email }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="text-zinc-400 truncate max-w-[200px] inline-block">{{ $contact->subject ?: '—' }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="text-zinc-500 text-xs">{{ $contact->created_at->translatedFormat('d M Y H:i') }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.contacts.show', $contact) }}" class="p-2 text-zinc-500 hover:text-amber-400 hover:bg-amber-500/10 rounded-lg transition-colors" title="Baca">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')" class="inline">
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
                            <td colspan="6" class="px-5 py-16 text-center text-zinc-600">Belum ada pesan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($contacts->hasPages())
            <div class="px-5 py-3 border-t border-zinc-800">
                {{ $contacts->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
