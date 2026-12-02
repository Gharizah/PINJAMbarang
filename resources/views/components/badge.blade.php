@props(['status' => null, 'label' => null, 'color' => null])

@php
    $map = [
        'tersedia' => 'green', 'selesai' => 'green', 'aktif' => 'green', 'active' => 'green', 'approved' => 'green',
        'admin' => 'navy', 'guru' => 'navy',
        'dipinjam' => 'blue', 'user' => 'blue', 'siswa' => 'blue', 'unread' => 'blue',
        'menunggu' => 'amber', 'warning' => 'amber',
        'arsip' => 'gray', 'nonaktif' => 'gray', 'inactive' => 'gray', 'read' => 'gray', 'archived' => 'gray',
        'ditolak' => 'red', 'rusak' => 'red', 'danger' => 'red',
    ];

    $key = $status ? strtolower((string) $status) : null;
    $resolved = $color ?? ($key ? ($map[$key] ?? 'gray') : 'gray');
    $text = $label ?? ($status !== null ? ucfirst(str_replace('_', ' ', (string) $status)) : $slot);
@endphp

<span {{ $attributes->merge(['class' => 'badge badge-'.$resolved]) }}>
    {{ $text ?: $slot }}
</span>
