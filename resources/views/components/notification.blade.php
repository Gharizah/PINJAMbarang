@props(['notification'])

@php
    $data = is_array($notification->data) ? $notification->data : json_decode($notification->data ?? '[]', true);
    $title = $data['title'] ?? 'Notifikasi';
    $message = $data['message'] ?? ($data['body'] ?? '');
    $unread = $notification->read_at === null;
@endphp

<div class="notif-item {{ $attributes->get('class') }}">
    <span class="notif-item-dot {{ $unread ? 'unread' : 'read' }}"></span>
    <div class="flex-1">
        <div class="notif-item-text">
            <span class="font-semibold">{{ $title }}</span>
            @if ($message) — {{ $message }} @endif
        </div>
        <div class="notif-item-time">{{ $notification->created_at?->diffForHumans() }}</div>
    </div>
    {{ $slot }}
</div>
