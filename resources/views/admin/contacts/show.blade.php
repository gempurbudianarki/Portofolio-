@extends('admin.layouts.app')

@section('title', 'Detail Pesan')
@section('heading', 'Detail Pesan')

@section('content')
<div class="max-w-3xl">

    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('admin.contacts.index') }}" class="inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-zinc-300 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>
        <div class="flex items-center gap-2">
            <span class="text-xs text-zinc-600">
                {{ $contact->is_read ? 'Sudah dibaca' : 'Belum dibaca' }}
            </span>
            <span class="w-2 h-2 rounded-full {{ $contact->is_read ? 'bg-zinc-600' : 'bg-amber-500 animate-pulse' }}"></span>
        </div>
    </div>

    <div class="border border-zinc-800 rounded-2xl bg-zinc-900/50 overflow-hidden">
        {{-- Header --}}
        <div class="px-6 py-5 border-b border-zinc-800">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <p class="text-lg font-semibold text-white mb-1">{{ $contact->name }}</p>
                    <a href="mailto:{{ $contact->email }}" class="text-sm text-amber-500 hover:text-amber-400 transition-colors">
                        {{ $contact->email }}
                    </a>
                </div>
                <span class="text-xs text-zinc-600 shrink-0">{{ $contact->created_at->translatedFormat('d M Y, H:i') }}</span>
            </div>
            @if($contact->subject)
                <div class="mt-3 pt-3 border-t border-zinc-800/50">
                    <p class="text-xs text-zinc-500 uppercase tracking-wider mb-1">Subjek</p>
                    <p class="text-sm text-white">{{ $contact->subject }}</p>
                </div>
            @endif
        </div>

        {{-- Message --}}
        <div class="px-6 py-5">
            <p class="text-xs text-zinc-500 uppercase tracking-wider mb-2">Pesan</p>
            <div class="text-sm text-zinc-300 leading-relaxed whitespace-pre-wrap">
                {{ $contact->message }}
            </div>
        </div>

        {{-- Actions --}}
        <div class="px-6 py-4 border-t border-zinc-800 bg-zinc-900/50 flex items-center justify-between">
            @if(!$contact->is_read)
                <span class="text-xs text-amber-400 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Ditandai sebagai sudah dibaca
                </span>
            @else
                <span></span>
            @endif
            <div class="flex items-center gap-2">
                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 border border-red-500/20 text-red-400 hover:bg-red-500/10 rounded-lg text-sm font-medium transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
