@extends('admin.layouts.app')

@section('title', 'Edit Profil')
@section('heading', 'Profil')

@section('content')
<div class="max-w-4xl">

    <div class="border border-zinc-800 rounded-2xl bg-zinc-900/50 p-6 sm:p-8 shadow-xl">
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Avatar & Hero --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-zinc-950/30 border border-zinc-800/80 p-5 rounded-2xl">
                    <label class="block text-sm font-semibold text-zinc-300 mb-3">Avatar Profil</label>
                    <div class="flex items-center gap-4">
                        @if($profile?->avatar)
                            <img src="{{ asset('storage/'.$profile->avatar) }}" alt="Avatar" class="w-16 h-16 rounded-2xl object-cover border border-zinc-700 shrink-0 shadow-lg shadow-black/30">
                        @else
                            <div class="w-16 h-16 rounded-2xl bg-zinc-800 border border-zinc-700 flex items-center justify-center text-zinc-500 shrink-0 font-bold">G</div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-zinc-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-zinc-800 file:text-zinc-300 hover:file:bg-zinc-700 file:cursor-pointer">
                            <p class="text-[10px] text-zinc-500 mt-1.5">Rasio 1:1, Max: 2MB (JPG, PNG, WEBP)</p>
                        </div>
                    </div>
                    @error('avatar')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                <div class="bg-zinc-950/30 border border-zinc-800/80 p-5 rounded-2xl">
                    <label class="block text-sm font-semibold text-zinc-300 mb-3">Hero Banner Background</label>
                    <div class="flex items-center gap-4">
                        @if($profile?->hero_image)
                            <img src="{{ asset('storage/'.$profile->hero_image) }}" alt="Hero" class="w-16 h-16 rounded-2xl object-cover border border-zinc-700 shrink-0 shadow-lg shadow-black/30">
                        @else
                            <div class="w-16 h-16 rounded-2xl bg-zinc-800 border border-zinc-700 flex items-center justify-center text-zinc-500 shrink-0 text-xs text-center p-1">No Image</div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-zinc-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-zinc-800 file:text-zinc-300 hover:file:bg-zinc-700 file:cursor-pointer">
                            <p class="text-[10px] text-zinc-500 mt-1.5">Rasio Lanskap, Max: 4MB (JPG, PNG, WEBP)</p>
                        </div>
                    </div>
                    @error('hero_image')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="border-t border-zinc-800 pt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Nama Lengkap *</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $profile?->full_name) }}" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('full_name')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Title</label>
                    <input type="text" name="title" value="{{ old('title', $profile?->title) }}" placeholder="Full-Stack Developer" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('title')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-2">Short Bio</label>
                <input type="text" name="short_bio" value="{{ old('short_bio', $profile?->short_bio) }}" placeholder="Deskripsi singkat..." class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                @error('short_bio')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-2">Bio</label>
                <textarea name="bio" rows="5" placeholder="Tentang kamu..." class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors resize-none">{{ old('bio', $profile?->bio) }}</textarea>
                @error('bio')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div class="border-t border-zinc-800 pt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $profile?->email) }}" placeholder="email@example.com" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('email')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile?->phone) }}" placeholder="+62..." class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('phone')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Location</label>
                    <input type="text" name="location" value="{{ old('location', $profile?->location) }}" placeholder="Banda Aceh" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                    @error('location')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Status</label>
                    <select name="available_status" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                        <option value="available" {{ old('available_status', $profile?->available_status) === 'available' ? 'selected' : '' }}>Available</option>
                        <option value="busy" {{ old('available_status', $profile?->available_status) === 'busy' ? 'selected' : '' }}>Busy</option>
                        <option value="open" {{ old('available_status', $profile?->available_status) === 'open' ? 'selected' : '' }}>Open for Work</option>
                    </select>
                    @error('available_status')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="border-t border-zinc-800 pt-6">
                <h3 class="text-sm font-semibold text-white mb-4">Social Links</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-2">GitHub URL (Utama)</label>
                        <input type="url" name="github_url" value="{{ old('github_url', $profile?->github_url) }}" placeholder="https://github.com/..." class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                        @error('github_url')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-2">GitHub URL (Kedua)</label>
                        <input type="url" name="github_secondary_url" value="{{ old('github_secondary_url', $profile?->github_secondary_url) }}" placeholder="https://github.com/..." class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                        @error('github_secondary_url')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-2">LinkedIn URL</label>
                        <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile?->linkedin_url) }}" placeholder="https://linkedin.com/in/..." class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                        @error('linkedin_url')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-2">Twitter URL</label>
                        <input type="url" name="twitter_url" value="{{ old('twitter_url', $profile?->twitter_url) }}" placeholder="https://twitter.com/..." class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                        @error('twitter_url')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-2">Website URL</label>
                        <input type="url" name="website_url" value="{{ old('website_url', $profile?->website_url) }}" placeholder="https://..." class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                        @error('website_url')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-400 mb-2">CV URL / Path</label>
                        <input type="text" name="cv_url" value="{{ old('cv_url', $profile?->cv_url) }}" placeholder="/uploads/cv.pdf" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-2.5 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/20 transition-colors">
                        @error('cv_url')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Riwayat Pendidikan --}}
            <div class="border-t border-zinc-800 pt-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-semibold text-white">Riwayat Pendidikan</h3>
                        <p class="text-xs text-zinc-500">Urutan riwayat pendidikan dari tingkat dasar ke atas</p>
                    </div>
                    <button type="button" onclick="addEducationRow()" class="px-3.5 py-1.5 bg-zinc-800 hover:bg-zinc-700 text-zinc-300 font-semibold rounded-lg text-xs transition-all active:scale-[0.98]">
                        + Tambah
                    </button>
                </div>

                <div id="education-container" class="space-y-3">
                    @foreach(($profile?->education ?? []) as $index => $edu)
                        <div class="education-row border border-zinc-800 bg-zinc-950/20 p-4 rounded-xl flex gap-3 items-start sm:items-center relative" data-index="{{ $index }}">
                            <div class="grid grid-cols-12 gap-3 flex-1 w-full">
                                <div class="col-span-12 sm:col-span-4">
                                    <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Nama Sekolah / Kampus *</label>
                                    <input type="text" name="education[{{ $index }}][school]" value="{{ $edu['school'] }}" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                                </div>
                                <div class="col-span-6 sm:col-span-3">
                                    <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Tingkat / Jurusan *</label>
                                    <input type="text" name="education[{{ $index }}][level]" value="{{ $edu['level'] }}" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                                </div>
                                <div class="col-span-3 sm:col-span-3">
                                    <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Tahun / Periode</label>
                                    <input type="text" name="education[{{ $index }}][year]" value="{{ $edu['year'] ?? '' }}" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                                </div>
                                <div class="col-span-3 sm:col-span-2">
                                    <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Emoji Icon</label>
                                    <input type="text" name="education[{{ $index }}][icon]" value="{{ $edu['icon'] ?? '📚' }}" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                                </div>
                            </div>
                            <button type="button" onclick="removeRow(this)" class="p-2 mt-5 sm:mt-0 text-zinc-500 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-colors shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Pengalaman Organisasi --}}
            <div class="border-t border-zinc-800 pt-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-semibold text-white">Pengalaman Organisasi</h3>
                        <p class="text-xs text-zinc-500">Daftar peran dan keaktifan organisasi kemahasiswaan</p>
                    </div>
                    <button type="button" onclick="addOrganizationRow()" class="px-3.5 py-1.5 bg-zinc-800 hover:bg-zinc-700 text-zinc-300 font-semibold rounded-lg text-xs transition-all active:scale-[0.98]">
                        + Tambah
                    </button>
                </div>

                <div id="organizations-container" class="space-y-3">
                    @foreach(($profile?->organizations ?? []) as $index => $org)
                        <div class="organization-row border border-zinc-800 bg-zinc-950/20 p-4 rounded-xl flex gap-3 items-start sm:items-center relative" data-index="{{ $index }}">
                            <div class="grid grid-cols-12 gap-3 flex-1 w-full">
                                <div class="col-span-12 sm:col-span-4">
                                    <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Peran / Jabatan *</label>
                                    <input type="text" name="organizations[{{ $index }}][role]" value="{{ $org['role'] }}" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                                </div>
                                <div class="col-span-12 sm:col-span-5">
                                    <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Organisasi / Lembaga *</label>
                                    <input type="text" name="organizations[{{ $index }}][org]" value="{{ $org['org'] }}" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                                </div>
                                <div class="col-span-6 sm:col-span-2">
                                    <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Emoji Icon</label>
                                    <input type="text" name="organizations[{{ $index }}][icon]" value="{{ $org['icon'] ?? '📌' }}" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                                </div>
                                <div class="col-span-6 sm:col-span-1 flex items-center justify-center pb-2">
                                    <label class="flex flex-col items-center gap-1.5 cursor-pointer">
                                        <span class="block text-[9px] font-semibold text-zinc-500 uppercase tracking-wider">Highlight</span>
                                        <input type="hidden" name="organizations[{{ $index }}][highlight]" value="0">
                                        <input type="checkbox" name="organizations[{{ $index }}][highlight]" value="1" {{ ($org['highlight'] ?? false) ? 'checked' : '' }} class="w-4 h-4 rounded border-zinc-700 bg-zinc-800 text-amber-500 focus:ring-amber-500/20">
                                    </label>
                                </div>
                            </div>
                            <button type="button" onclick="removeRow(this)" class="p-2 mt-5 sm:mt-0 text-zinc-500 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-colors shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800">
                <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 border border-zinc-700 text-zinc-400 hover:text-white hover:border-zinc-600 rounded-lg text-sm font-medium transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-black font-semibold rounded-lg text-sm transition-all active:scale-[0.98]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    let eduIndex = {{ count($profile?->education ?? []) }};
    let orgIndex = {{ count($profile?->organizations ?? []) }};

    function removeRow(btn) {
        btn.closest('.education-row, .organization-row').remove();
    }

    function addEducationRow() {
        const container = document.getElementById('education-container');
        const html = `
            <div class="education-row border border-zinc-800 bg-zinc-950/20 p-4 rounded-xl flex gap-3 items-start sm:items-center relative" data-index="${eduIndex}">
                <div class="grid grid-cols-12 gap-3 flex-1 w-full">
                    <div class="col-span-12 sm:col-span-4">
                        <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Nama Sekolah / Kampus *</label>
                        <input type="text" name="education[${eduIndex}][school]" required placeholder="Nama Kampus" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                    </div>
                    <div class="col-span-6 sm:col-span-3">
                        <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Tingkat / Jurusan *</label>
                        <input type="text" name="education[${eduIndex}][level]" required placeholder="S1 Ilmu Komputer" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                    </div>
                    <div class="col-span-3 sm:col-span-3">
                        <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Tahun / Periode</label>
                        <input type="text" name="education[${eduIndex}][year]" placeholder="2022 - Sekarang" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                    </div>
                    <div class="col-span-3 sm:col-span-2">
                        <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Emoji Icon</label>
                        <input type="text" name="education[${eduIndex}][icon]" value="🎓" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                    </div>
                </div>
                <button type="button" onclick="removeRow(this)" class="p-2 mt-5 sm:mt-0 text-zinc-500 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-colors shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        eduIndex++;
    }

    function addOrganizationRow() {
        const container = document.getElementById('organizations-container');
        const html = `
            <div class="organization-row border border-zinc-800 bg-zinc-950/20 p-4 rounded-xl flex gap-3 items-start sm:items-center relative" data-index="${orgIndex}">
                <div class="grid grid-cols-12 gap-3 flex-1 w-full">
                    <div class="col-span-12 sm:col-span-4">
                        <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Peran / Jabatan *</label>
                        <input type="text" name="organizations[${orgIndex}][role]" required placeholder="Anggota" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                    </div>
                    <div class="col-span-12 sm:col-span-5">
                        <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Organisasi / Lembaga *</label>
                        <input type="text" name="organizations[${orgIndex}][org]" required placeholder="Himpunan Mahasiswa" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                    </div>
                    <div class="col-span-6 sm:col-span-2">
                        <label class="block text-[10px] font-semibold text-zinc-500 uppercase tracking-wider mb-1">Emoji Icon</label>
                        <input type="text" name="organizations[${orgIndex}][icon]" value="📌" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-white text-sm placeholder-zinc-500 focus:outline-none focus:border-amber-500/50">
                    </div>
                    <div class="col-span-6 sm:col-span-1 flex items-center justify-center pb-2">
                        <label class="flex flex-col items-center gap-1.5 cursor-pointer">
                            <span class="block text-[9px] font-semibold text-zinc-500 uppercase tracking-wider">Highlight</span>
                            <input type="hidden" name="organizations[${orgIndex}][highlight]" value="0">
                            <input type="checkbox" name="organizations[${orgIndex}][highlight]" value="1" class="w-4 h-4 rounded border-zinc-700 bg-zinc-800 text-amber-500 focus:ring-amber-500/20">
                        </label>
                    </div>
                </div>
                <button type="button" onclick="removeRow(this)" class="p-2 mt-5 sm:mt-0 text-zinc-500 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-colors shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        orgIndex++;
    }
</script>
@endsection
