@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="border border-zinc-800 rounded-xl bg-zinc-900/50 p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Projects</span>
                <span class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-white">{{ $stats['projects'] }}</p>
        </div>

        <div class="border border-zinc-800 rounded-xl bg-zinc-900/50 p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Skills</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 01-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-white">{{ $stats['skills'] }}</p>
        </div>

        <div class="border border-zinc-800 rounded-xl bg-zinc-900/50 p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Contacts</span>
                <span class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-white">{{ $stats['contacts'] }}</p>
        </div>

        <div class="border border-zinc-800 rounded-xl bg-zinc-900/50 p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-zinc-500 uppercase tracking-wider">Unread</span>
                <span class="w-8 h-8 rounded-lg bg-red-500/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-white">{{ $stats['unread_contacts'] }}</p>
        </div>
    </div>

    {{-- Recent Contacts --}}
    <div class="border border-zinc-800 rounded-xl bg-zinc-900/50 overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-800 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-white">Pesan Terbaru</h2>
            <a href="{{ route('admin.contacts.index') }}" class="text-xs text-amber-500 hover:text-amber-400 transition-colors">Lihat semua &rarr;</a>
        </div>

        @forelse($recentContacts as $contact)
            <div class="px-5 py-3.5 border-b border-zinc-800/50 last:border-0 flex items-center gap-3 hover:bg-zinc-800/30 transition-colors">
                <span class="w-2 h-2 rounded-full shrink-0 {{ $contact->is_read ? 'bg-zinc-600' : 'bg-amber-500' }}"></span>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-white truncate">{{ $contact->name }}</p>
                    <p class="text-xs text-zinc-500 truncate">{{ $contact->subject ?: 'Tanpa subjek' }}</p>
                </div>
                <span class="text-[11px] text-zinc-600 shrink-0">{{ $contact->created_at->diffForHumans() }}</span>
            </div>
        @empty
            <div class="px-5 py-10 text-center text-sm text-zinc-600">Belum ada pesan.</div>
        @endforelse
    </div>

</div>
@endsection
