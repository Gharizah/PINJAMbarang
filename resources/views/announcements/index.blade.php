@extends('layouts.app')
@section('title', 'Pengumuman')
@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Pengumuman</h1>
        <p class="text-sm text-app-muted">Informasi terbaru untuk pengguna.</p>
    </div>

    @if ($announcements->isEmpty())
        <x-card><x-empty-state title="Belum ada pengumuman" /></x-card>
    @else
        <div class="space-y-4">
            @foreach ($announcements as $announcement)
                <x-card>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="font-bold text-slate-900">{{ $announcement->title }}</h2>
                            <p class="text-sm text-app-muted mt-1">{{ $announcement->created_at?->format('d M Y') }}</p>
                        </div>
                        <x-badge :status="$announcement->status" />
                    </div>
                    <p class="text-sm text-slate-600 mt-3 whitespace-pre-line">{{ $announcement->content }}</p>
                </x-card>
            @endforeach
        </div>
        <div class="mt-5">{{ $announcements->links() }}</div>
    @endif
@endsection
