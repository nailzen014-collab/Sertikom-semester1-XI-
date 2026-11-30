@props(['activities'])

@php
    $gaya = [
        \App\Models\AdminActivity::AKSI_DITAMBAHKAN => 'bg-parkGreen-100 text-parkGreen-800',
        \App\Models\AdminActivity::AKSI_DIPERBARUI => 'bg-park-100 text-park-800',
        \App\Models\AdminActivity::AKSI_DIHAPUS => 'bg-red-100 text-red-800',
    ];
@endphp

@if ($activities->isEmpty())
    <p class="text-sm text-ink-500">Belum ada aktivitas pengelolaan akun admin.</p>
@else
    <ul class="space-y-2">
        @foreach ($activities as $activity)
            <li class="flex flex-wrap items-center justify-between gap-2">
                <span class="admin-badge {{ $gaya[$activity->aksi] ?? 'bg-ink-100 text-ink-700' }}">
                    {{ $activity->actor_nama }} {{ $activity->aksi }} {{ $activity->subjek_nama }}
                </span>
                <time class="text-xs text-ink-500" datetime="{{ $activity->created_at?->toIso8601String() }}">
                    {{ $activity->created_at?->translatedFormat('d M Y H:i') }}
                </time>
            </li>
        @endforeach
    </ul>
@endif
